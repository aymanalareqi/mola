<?php

use App\Enums\MediaPostStatus;
use App\Filament\Resources\GalleryAlbums\GalleryAlbumResource;
use App\Filament\Resources\GalleryAlbums\Pages\CreateGalleryAlbum;
use App\Filament\Resources\GalleryAlbums\Pages\EditGalleryAlbum;
use App\Filament\Resources\GalleryVideos\GalleryVideoResource;
use App\Filament\Resources\GalleryVideos\Pages\CreateGalleryVideo;
use App\Filament\Resources\GalleryVideos\Pages\EditGalleryVideo;
use App\Filament\Resources\PressReleases\Pages\CreatePressRelease;
use App\Filament\Resources\PressReleases\Pages\EditPressRelease;
use App\Filament\Resources\PressReleases\PressReleaseResource;
use App\Models\Admin;
use App\Models\AwarenessMessage;
use App\Models\GalleryAlbum;
use App\Models\GalleryVideo;
use App\Models\PressRelease;
use Database\Seeders\MediaCenterExampleSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('links each media section and restricts details and uploaded playback to published records', function (): void {
    $this->withoutVite();
    Storage::fake('uploads');
    Storage::fake('local');
    $this->seed(MediaCenterExampleSeeder::class);

    $this->get('/en/news')->assertOk()
        ->assertSee('/en/press-releases')->assertSee('/en/photos')->assertSee('/en/videos');
    $release = PressRelease::latest('published_at')->firstOrFail();
    $this->get('/en/press-releases?q=annual')->assertOk()
        ->assertSeeText($release->getTranslation('title', 'en'));
    $this->get('/en/press-releases/'.$release->slug)->assertOk()->assertSeeText('Sample entry from the media center design.');
    $this->get('/events/'.$release->slug)->assertNotFound();
    $release->update(['status' => MediaPostStatus::Draft]);
    $this->get('/press-releases/'.$release->slug)->assertNotFound();

    $album = GalleryAlbum::firstOrFail();
    $this->get('/photos')->assertOk()->assertSee('/photos/'.$album->slug);
    $this->get('/photos/'.$album->slug)->assertOk()->assertSee('role="group"', false);
    $album->update(['status' => MediaPostStatus::Draft]);
    $this->get('/photos')->assertOk()->assertDontSee('/photos/'.$album->slug);
    $this->get('/photos/'.$album->slug)->assertNotFound();
    $album->update(['status' => MediaPostStatus::Published, 'published_at' => now()->addDay()]);
    $this->get('/photos/'.$album->slug)->assertNotFound();

    $video = GalleryVideo::firstOrFail();
    $this->get('/en/videos')->assertOk()->assertSee('/en/videos/'.$video->slug);
    $this->get('/en/videos/'.$video->slug)->assertOk()->assertSee('/en/videos/'.$video->slug.'/stream');
    $this->get('/en/videos/'.$video->slug.'/stream', ['Range' => 'bytes=0-63'])->assertStatus(206)
        ->assertHeader('content-type', 'video/mp4');
    $video->update(['status' => MediaPostStatus::Draft]);
    $this->get('/en/videos')->assertOk()->assertDontSee('/en/videos/'.$video->slug);
    $this->get('/videos/'.$video->slug)->assertNotFound();
    $this->get('/videos/'.$video->slug.'/stream')->assertNotFound();
});

it('manages press releases, ordered album photos and interchangeable video sources in Filament', function (): void {
    Storage::fake('uploads');
    Storage::fake('local');
    Storage::fake(config('filesystems.default'));
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $admin = Admin::create(['name' => 'Media editor', 'email' => 'media-gallery-editor@example.test', 'password' => 'test-editor-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);
    $admin->givePermissionTo(Permission::findOrCreate('ViewAny:MediaPost', Admin::GUARD));
    foreach (['press-releases', 'gallery-albums', 'gallery-videos'] as $path) {
        $this->get('/admin/'.$path)->assertForbidden();
    }

    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->get(PressReleaseResource::getUrl('create'))->assertOk()->assertSeeText(__('Press release content'));
    Livewire::test(CreatePressRelease::class)->fillForm([
        'slug' => 'sample-release', 'title' => ['ar' => 'بيان'], 'body' => ['ar' => 'نص البيان'],
        'status' => MediaPostStatus::Draft->value,
    ])->call('create')->assertHasNoErrors();
    $release = PressRelease::sole();
    expect($release->cover_path)->toBe('');
    $this->get(PressReleaseResource::getUrl('view', ['record' => $release]))->assertOk()->assertSeeText('نص البيان');
    $this->get(PressReleaseResource::getUrl('edit', ['record' => $release]))->assertOk()->assertSeeText(__('Publication'));
    Livewire::test(EditPressRelease::class, ['record' => $release->getRouteKey()])
        ->fillForm(['title.en' => 'Press release'])->call('save')->assertHasNoErrors();
    expect($release->fresh()->getTranslation('title', 'ar'))->toBe('بيان');

    foreach (['covers/cover.webp', 'photos/one.webp', 'photos/two.webp'] as $asset) {
        Storage::disk('uploads')->put("media/albums/{$asset}", 'test-image');
    }

    $album = GalleryAlbum::create(['slug' => 'sample-album', 'title' => ['ar' => 'ألبوم'], 'cover_path' => 'media/albums/covers/cover.webp']);
    $album->photos()->create(['image_path' => 'media/albums/photos/two.webp', 'alt_text' => ['ar' => 'الثانية'], 'sort_order' => 2]);
    $album->photos()->create(['image_path' => 'media/albums/photos/one.webp', 'alt_text' => ['ar' => 'الأولى'], 'sort_order' => 1]);
    $this->get(GalleryAlbumResource::getUrl('view', ['record' => $album]))->assertOk()->assertSeeText(__('Album photos'));
    $this->get(GalleryAlbumResource::getUrl('edit', ['record' => $album]))->assertOk()->assertSeeText(__('Publication'));
    Livewire::test(EditGalleryAlbum::class, ['record' => $album->getRouteKey()])
        ->fillForm(['title.en' => 'Edited album'])->call('save')->assertHasNoErrors();

    expect($album->refresh()->getTranslation('title', 'en'))->toBe('Edited album')
        ->and($album->photos->pluck('alt_text')->all())->toBe(['الأولى', 'الثانية']);

    $this->get(GalleryAlbumResource::getUrl('create'))->assertOk()->assertSeeText(__('Album photos'));
    $createAlbum = Livewire::test(CreateGalleryAlbum::class)->fillForm([
        'slug' => 'uploaded-album',
        'title' => ['ar' => 'ألبوم مرفوع'],
        'description' => ['ar' => '<p>وصف <strong>الألبوم</strong></p>'],
        'cover_path' => UploadedFile::fake()->image('cover.jpg'),
    ]);
    $photoKey = array_key_first($createAlbum->get('data.photos'));
    $createAlbum->set("data.photos.{$photoKey}.image_path", [UploadedFile::fake()->image('photo.jpg')])
        ->call('create')->assertHasNoErrors();
    $uploadedAlbum = GalleryAlbum::where('slug', 'uploaded-album')->sole();
    Storage::disk('uploads')->assertExists($uploadedAlbum->photos()->sole()->image_path);
    expect($uploadedAlbum->status)->toBe(MediaPostStatus::Draft);
    $albumPage = Livewire::test(EditGalleryAlbum::class, ['record' => $uploadedAlbum->getRouteKey()])
        ->fillForm(['status' => MediaPostStatus::Published->value])
        ->call('save')->assertHasErrors(['data.published_at' => 'required']);
    $albumPage->fillForm(['published_at' => now()->subMinute()->toDateTimeString()])
        ->call('save')->assertHasNoErrors();
    expect($uploadedAlbum->fresh()->status)->toBe(MediaPostStatus::Published);
    $this->get('/photos/uploaded-album')->assertOk()->assertSee('<strong>الألبوم</strong>', false);
    $this->get(GalleryAlbumResource::getUrl('view', ['record' => $uploadedAlbum]))->assertSee('<strong>الألبوم</strong>', false);

    $this->get(GalleryVideoResource::getUrl('create'))->assertOk()->assertSeeText(__('Video source'));
    Livewire::test(CreateGalleryVideo::class)->fillForm([
        'slug' => 'sample-video', 'title' => ['ar' => 'فيديو'],
        'description' => ['ar' => '<p>وصف <u>الفيديو</u></p>', 'en' => '<p>Video <em>description</em></p>'],
        'thumbnail_path' => UploadedFile::fake()->image('video.jpg'),
        'video_source' => 'youtube', 'youtube_id' => 'https://youtu.be/M7lc1UVf-VE',
    ])->call('create')->assertHasNoErrors();
    $video = GalleryVideo::sole();
    expect($video->youtube_id)->toBe('M7lc1UVf-VE')->and($video->video_path)->toBeNull()
        ->and($video->status)->toBe(MediaPostStatus::Draft);

    Livewire::test(EditGalleryVideo::class, ['record' => $video->getRouteKey()])->fillForm([
        'video_source' => 'upload',
        'video_path' => UploadedFile::fake()->create('preview.mp4', 32, 'video/mp4'),
    ])->call('save')->assertHasNoErrors();
    expect($video->refresh()->youtube_id)->toBeNull()->and($video->video_path)->not->toBeNull();
    Storage::disk('local')->assertExists($video->video_path);

    Livewire::test(EditGalleryVideo::class, ['record' => $video->getRouteKey()])->fillForm([
        'video_source' => 'youtube', 'youtube_id' => 'https://example.test/watch?v=M7lc1UVf-VE',
    ])->call('save')->assertHasErrors(['data.youtube_id']);

    Livewire::test(EditGalleryVideo::class, ['record' => $video->getRouteKey()])->fillForm([
        'video_source' => 'youtube', 'youtube_id' => 'https://www.youtube.com/shorts/M7lc1UVf-VE',
    ])->call('save')->assertHasNoErrors();
    expect($video->refresh()->video_path)->toBeNull()->and($video->youtube_id)->toBe('M7lc1UVf-VE');

    $editUrl = GalleryVideoResource::getUrl('edit', ['record' => $video]);
    $viewUrl = GalleryVideoResource::getUrl('view', ['record' => $video]);
    $this->get($editUrl)->assertOk()->assertSeeText(__('Video source'));
    foreach (['ar' => 'rtl', 'en' => 'ltr'] as $locale => $direction) {
        app()->setLocale($locale);
        $this->get($viewUrl)->assertOk()->assertSee('dir="'.$direction.'"', false)
            ->assertSeeText(__('Publication'))->assertSee('M7lc1UVf-VE');
    }

    Livewire::test(EditGalleryVideo::class, ['record' => $video->getRouteKey()])
        ->fillForm(['status' => MediaPostStatus::Published->value, 'published_at' => now()->subMinute()->toDateTimeString()])
        ->call('save')->assertHasNoErrors();
    $this->withoutVite();
    foreach (['', '/en'] as $prefix) {
        $url = $prefix.'/videos/'.$video->slug;
        $this->get($url)->assertOk()
            ->assertSee($prefix === '' ? '<u>الفيديو</u>' : '<em>description</em>', false)
            ->assertSee('https://www.youtube.com/embed/M7lc1UVf-VE?playsinline=1&autoplay=1')
            ->assertDontSee($url.'/stream');
        $this->get($url.'/stream')->assertNotFound();
    }
});

it('uses plain excerpts for formatted press releases and awareness messages', function (): void {
    $this->withoutVite();
    $data = [
        'title' => ['ar' => 'عنوان'],
        'body' => ['ar' => '<p>نص <strong>مهم</strong></p><p>وفقرة أخرى</p>'],
        'status' => MediaPostStatus::Published, 'published_at' => now()->subMinute(),
    ];
    PressRelease::create($data + ['slug' => 'formatted-press']);
    AwarenessMessage::create($data + ['slug' => 'formatted-message', 'cover_path' => 'image.jpg']);
    foreach (['/press-releases', '/'] as $path) {
        $this->get($path)->assertOk()->assertSeeText('نص مهم وفقرة أخرى')->assertDontSee('<strong>مهم</strong>', false);
    }
    foreach (['/press-releases/formatted-press', '/awareness/formatted-message'] as $path) {
        $this->get($path)->assertOk()->assertSee('<strong>مهم</strong>', false);
    }
});
