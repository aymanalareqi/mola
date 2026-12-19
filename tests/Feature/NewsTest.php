<?php

use App\Enums\MediaPostStatus;
use App\Filament\Resources\News\Pages\CreateNews;
use App\Filament\Resources\News\Pages\EditNews;
use App\Models\Admin;
use App\Models\MediaPost;
use Database\Seeders\NewsSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('shows only eligible news on the homepage, in search, and at the public article URL', function (): void {
    $this->withoutVite();
    Storage::fake();
    $this->travelTo(now()->setDate(2026, 12, 17));

    $this->seed(NewsSeeder::class);
    $lead = MediaPost::query()->findOrFail(1);
    Storage::assertExists($lead->cover_path);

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
        ->assertSee('href="'.url('/en/news/'.$lead->slug).'"', false);

    $this->get('/en/news/'.$lead->slug)->assertOk()
        ->assertSee('lang="en" dir="ltr"', false)
        ->assertSeeText('Representatives from the legal departments')
        ->assertSeeText('More news');

    $this->get('/ar/news/'.$lead->slug)->assertRedirect('/news/'.$lead->slug);

    foreach (['draft-news', 'future-news', 'undated-news', 'event-only'] as $slug) {
        $this->get('/en/news/'.$slug)->assertNotFound();
    }

    $lead->update(['status' => MediaPostStatus::Draft]);
    $this->seed(NewsSeeder::class);
    expect($lead->refresh()->status)->toBe(MediaPostStatus::Draft);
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
        ->assertSee('<div dir="auto">محتوى الخبر<br>', false)
        ->assertSee('<div dir="auto">News body with &lt;em&gt;literal text&lt;/em&gt;</div>', false)
        ->assertDontSee('whitespace-pre-wrap', false);
});
