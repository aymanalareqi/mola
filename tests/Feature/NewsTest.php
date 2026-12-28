<?php

use App\Enums\MediaPostStatus;
use App\Filament\Resources\News\Pages\CreateNews;
use App\Filament\Resources\News\Pages\EditNews;
use App\Models\Admin;
use App\Models\MediaPost;
use Database\Seeders\NewsSeeder;
use Filament\Facades\Filament;
use Filament\Forms\Components\Repeater;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('shows only eligible news on the homepage, in search, and at the public article URL', function (): void {
    $this->withoutVite();
    Storage::fake();
    Storage::fake('uploads');
    Storage::fake('local');
    $this->travelTo(now()->setDate(2026, 12, 17));

    $this->seed(NewsSeeder::class);
    $lead = MediaPost::query()->findOrFail(1);
    Storage::assertExists($lead->cover_path);
    expect($lead->news_images)->toHaveCount(4)->and($lead->news_videos)->toHaveCount(1);
    Storage::disk('uploads')->assertExists($lead->news_images);
    Storage::disk('local')->assertExists($lead->news_videos[0]['video_path']);

    foreach ([
        ['slug' => 'draft-news', 'status' => MediaPostStatus::Draft, 'published_at' => now()->subDay()],
        ['slug' => 'future-news', 'published_at' => now()->addDay()],
        ['slug' => 'undated-news', 'published_at' => null],
        ['slug' => 'event-only', 'type' => 'event'],
    ] as $attributes) {
        MediaPost::query()->create([
            'title' => ['ar' => 'خبر مخفي', 'en' => 'Hidden entry'],
            'body' => ['ar' => 'محتوى مخفي'],
            'cover_path' => $lead->cover_path,
            'status' => MediaPostStatus::Published,
            'published_at' => now()->subDay(),
            ...$attributes,
        ]);
    }

    $this->get('/en')
        ->assertOk()
        ->assertSeeTextInOrder(['Ministry news', $lead->getTranslation('title', 'en')])
        ->assertSee('href="'.url('/en/news/'.$lead->slug).'"', false)
        ->assertDontSeeText('Hidden entry');

    $this->get('/en/news?q=forum')->assertOk()
        ->assertSeeText($lead->getTranslation('title', 'en'))
        ->assertDontSeeText('Al Bayda office director')
        ->assertDontSeeText('Hidden entry');

    $this->get('/news/'.$lead->slug)->assertOk()
        ->assertSee('lang="ar" dir="rtl"', false)
        ->assertSeeText($lead->getTranslation('title', 'ar'))
        ->assertSeeText('اختُتمت في العاصمة المؤقتة عدن')
        ->assertSee('images/mola/site/share/telegram.svg')
        ->assertSee('images/mola/site/share/linkedin.svg')
        ->assertSee('href="'.url('/en/news/'.$lead->slug).'"', false);

    $this->get('/en/news/'.$lead->slug)->assertOk()
        ->assertSee('lang="en" dir="ltr"', false)
        ->assertSeeText('Representatives from the legal departments')
        ->assertSeeText('More news');

    $this->get('/ar/news/'.$lead->slug)->assertRedirect('/news/'.$lead->slug);

    foreach (['draft-news', 'future-news', 'undated-news', 'event-only'] as $slug) {
        $this->get('/en/news/'.$slug)->assertNotFound();
    }

    $lead->update(['status' => MediaPostStatus::Draft, 'news_images' => [], 'news_videos' => []]);
    $this->seed(NewsSeeder::class);
    expect($lead->refresh()->status)->toBe(MediaPostStatus::Draft)
        ->and($lead->news_images)->toBe([])->and($lead->news_videos)->toBe([]);
    $this->get('/news/'.$lead->slug)->assertNotFound();
});

it('manages bilingual news in Filament and requires a publication date for published articles', function (): void {
    Storage::fake();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $admin = Admin::create([
        'name' => 'News editor',
        'email' => 'news-editor@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));

    $this->actingAs($admin, Admin::GUARD)->get('/admin/news')->assertForbidden();
    $admin->givePermissionTo(Permission::findOrCreate('ViewAny:MediaPost', Admin::GUARD));
    $this->get('/admin/news')->assertOk();
    $this->get('/admin/news/create')->assertForbidden();

    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $form = [
        'title' => ['ar' => 'عنوان الخبر', 'en' => 'News headline'],
        'summary' => ['ar' => 'ملخص الخبر', 'en' => 'News summary'],
        'body' => ['ar' => "محتوى الخبر\nالفقرة الثانية", 'en' => 'News body with <em>literal text</em>'],
        'slug' => 'bilingual-news',
        'status' => MediaPostStatus::Published->value,
    ];

    Livewire::test(CreateNews::class)->fillForm($form)->call('create')->assertHasFormErrors(['published_at' => 'required']);

    Livewire::test(CreateNews::class)
        ->fillForm([...$form, 'published_at' => now()->subMinute()->toDateTimeString(), 'cover_path' => UploadedFile::fake()->image('news.jpg')])
        ->call('create')->assertHasNoFormErrors();

    $article = MediaPost::sole();
    Storage::assertExists($article->cover_path);

    Livewire::test(EditNews::class, ['record' => $article->getKey()])
        ->fillForm(['title.en' => 'Updated headline'])->call('save')->assertHasNoFormErrors();

    expect($article->refresh()->getTranslations('title'))->toBe(['ar' => 'عنوان الخبر', 'en' => 'Updated headline'])
        ->and($article->type)->toBe(MediaPost::TYPE_NEWS)
        ->and($article->status)->toBe(MediaPostStatus::Published);
    $this->get('/admin/news/'.$article->getKey())->assertOk()
        ->assertSee('Updated headline')
        ->assertSee('<p>محتوى الخبر<br />الفقرة الثانية</p>', false)
        ->assertSee('<p>News body with &lt;em&gt;literal text&lt;/em&gt;</p>', false)
        ->assertDontSee('whitespace-pre-wrap', false);

    Storage::fake('local');
    $restoreRepeater = Repeater::fake();

    try {
        Livewire::test(EditNews::class, ['record' => $article->getKey()])
            ->fillForm([
                'news_images' => [UploadedFile::fake()->image('first.jpg'), UploadedFile::fake()->image('second.jpg')],
                'news_videos' => [
                    ['video_source' => 'upload', 'video_path' => [
                        UploadedFile::fake()->createWithContent('news.mp4', file_get_contents(database_path('seeders/assets/media-gallery/meeting.mp4')))
                            ->mimeType('video/mp4'),
                    ]],
                    ['video_source' => 'youtube', 'youtube_id' => 'https://youtu.be/M7lc1UVf-VE'],
                ],
            ])->call('save')->assertHasNoFormErrors();

        $article->refresh();
        expect($article->news_images)->toHaveCount(2)
            ->and($article->news_videos)->toHaveCount(2)
            ->and($article->news_videos[1]['youtube_id'])->toBe('M7lc1UVf-VE');
        Storage::disk('uploads')->assertExists($article->news_images);
        Storage::disk('local')->assertExists($article->news_videos[0]['video_path']);
        $this->get('/admin/news/'.$article->getKey())->assertOk()
            ->assertSee($article->news_images[0])->assertSee('M7lc1UVf-VE');

        Livewire::test(EditNews::class, ['record' => $article->getKey()])
            ->fillForm(['title.en' => 'Latest headline'])->call('save')->assertHasNoFormErrors();
        expect($article->fresh()->news_videos)->toBe($article->news_videos);
    } finally {
        $restoreRepeater();
    }

    $this->withoutVite();
    foreach (['', '/en'] as $prefix) {
        $url = $prefix.'/news/'.$article->slug;
        $this->get($url)->assertOk()->assertSeeInOrder([
            $article->news_images[0],
            $article->news_images[1],
            $url.'/videos/0/stream',
            'https://www.youtube.com/embed/M7lc1UVf-VE',
        ]);
        $this->get($url.'/videos/0/stream', ['Range' => 'bytes=0-63'])->assertStatus(206);
        $this->get($url.'/videos/1/stream')->assertNotFound();
    }
    $article->update(['status' => MediaPostStatus::Draft]);
    $this->get('/news/'.$article->slug.'/videos/0/stream')->assertNotFound();
});

it('saves bilingual article formatting, sanitizes markup and preserves the other language on edit', function (): void {
    $this->withoutVite();
    Storage::fake();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Writer', 'email' => 'writer@example.test', 'password' => 'a-test-password']);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);

    $page = Livewire::test(CreateNews::class)->fillForm([
        'title.ar' => 'خبر منسق', 'slug' => 'formatted-news',
        'status' => MediaPostStatus::Published->value, 'published_at' => now()->subDay()->toDateTimeString(),
        'cover_path' => UploadedFile::fake()->image('poster.jpg'),
        'body.ar' => '<p></p><p><br></p>',
    ]);
    $page->call('create')->assertHasFormErrors(['body.ar']);

    $page->fillForm([
        'body.ar' => '<h2>العنوان الأول</h2><p style="text-align: center"><strong>نص بارز</strong></p>'
            .'<ul><li><p>بند في القائمة</p></li></ul><blockquote><p>اقتباس</p></blockquote>'
            .'<p><a href="https://example.test/more">للمزيد</a></p>',
        'body.en' => '<p>An <em>English</em> paragraph.</p>',
    ])->call('create')->assertHasNoFormErrors();

    $news = MediaPost::sole();
    $arabic = $news->getTranslation('body', 'ar');
    expect($arabic)->toContain('<h2>العنوان الأول</h2>', 'text-align: center', '<strong>نص بارز</strong>', '<ul>', '<blockquote>', 'href="https://example.test/more"');
    $this->get('/admin/news/'.$news->id)->assertOk()->assertSee('<strong>نص بارز</strong>', false);
    $this->get('/news/formatted-news')->assertOk()->assertSee('<h2>العنوان الأول</h2>', false)->assertDontSee('&lt;h2&gt;', false);
    $this->get('/en/news/formatted-news')->assertOk()->assertSee('<em>English</em>', false);

    Livewire::test(EditNews::class, ['record' => $news->id])
        ->fillForm(['body.en' => '<p>Edited <u>translation</u></p>'])->call('save')->assertHasNoFormErrors();
    expect($news->refresh()->getTranslation('body', 'ar'))->toBe($arabic);
    $this->get('/en/news/formatted-news')->assertSee('<u>translation</u>', false);

    $news->update(['body' => ['ar' => '<p style="position:fixed" onclick="badClick()">آمن<script>badScript()</script>'
        .'<a href="javascript:badLink()">رابط</a><img src="badImage"></p>']]);
    foreach (['/news/formatted-news', '/admin/news/'.$news->id] as $url) {
        $this->get($url)->assertOk()->assertSeeText('آمن')->assertDontSee('badClick')->assertDontSee('badScript')
            ->assertDontSee('badLink')->assertDontSee('badImage')->assertDontSee('style="position:fixed"', false);
    }
});
