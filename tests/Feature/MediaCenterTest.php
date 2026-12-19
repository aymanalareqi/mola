<?php

use App\Enums\MediaPostStatus;
use App\Filament\Resources\GalleryAlbums\Pages\ManageGalleryAlbums;
use App\Filament\Resources\GalleryVideos\Pages\ManageGalleryVideos;
use App\Filament\Resources\PressReleases\Pages\ManagePressReleases;
use App\Models\Admin;
use App\Models\GalleryAlbum;
use App\Models\GalleryVideo;
use App\Models\PressRelease;
use Database\Seeders\MediaCenterExampleSeeder;
use Filament\Actions\Testing\TestAction;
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
    $album->update(['published_at' => now()->addDay()]);
    $this->get('/photos/'.$album->slug)->assertNotFound();

    $video = GalleryVideo::firstOrFail();
    $this->get('/en/videos')->assertOk()->assertSee('/en/videos/'.$video->slug);
    $this->get('/en/videos/'.$video->slug)->assertOk()->assertSee('/en/videos/'.$video->slug.'/stream');
    $this->get('/en/videos/'.$video->slug.'/stream', ['Range' => 'bytes=0-63'])->assertStatus(206)
        ->assertHeader('content-type', 'video/mp4');
    $video->update(['published_at' => null]);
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
    Livewire::test(ManagePressReleases::class)->callAction('create', [
        'slug' => 'sample-release', 'title' => ['ar' => 'بيان'], 'body' => ['ar' => 'نص البيان'],
        'status' => MediaPostStatus::Draft->value,
    ])->assertHasNoActionErrors();
    expect(PressRelease::sole()->cover_path)->toBe('');

    foreach (['covers/cover.webp', 'photos/one.webp', 'photos/two.webp'] as $asset) {
        Storage::disk('uploads')->put("media/albums/{$asset}", 'test-image');
    }

    $album = GalleryAlbum::create(['slug' => 'sample-album', 'title' => ['ar' => 'ألبوم'], 'cover_path' => 'media/albums/covers/cover.webp']);
    $album->photos()->create(['image_path' => 'media/albums/photos/two.webp', 'alt_text' => ['ar' => 'الثانية'], 'sort_order' => 2]);
    $album->photos()->create(['image_path' => 'media/albums/photos/one.webp', 'alt_text' => ['ar' => 'الأولى'], 'sort_order' => 1]);
    Livewire::test(ManageGalleryAlbums::class)->callAction(TestAction::make('edit')->table($album), [
        'title.en' => 'Edited album',
    ])->assertHasNoActionErrors();

    expect($album->refresh()->getTranslation('title', 'en'))->toBe('Edited album')
        ->and($album->photos->pluck('alt_text')->all())->toBe(['الأولى', 'الثانية']);

    $createAlbum = Livewire::test(ManageGalleryAlbums::class)->mountAction('create')->setActionData([
        'slug' => 'uploaded-album',
        'title' => ['ar' => 'ألبوم مرفوع'],
        'cover_path' => UploadedFile::fake()->image('cover.jpg'),
    ]);
    $photoKey = array_key_first($createAlbum->instance()->mountedActions[0]['data']['photos']);
    $createAlbum->set("mountedActions.0.data.photos.{$photoKey}.image_path", [UploadedFile::fake()->image('photo.jpg')])
        ->callMountedAction()->assertHasNoActionErrors();
    $uploadedAlbum = GalleryAlbum::where('slug', 'uploaded-album')->sole();
    Storage::disk('uploads')->assertExists($uploadedAlbum->photos()->sole()->image_path);

    $videos = Livewire::test(ManageGalleryVideos::class)->callAction('create', [
        'slug' => 'sample-video', 'title' => ['ar' => 'فيديو'],
        'thumbnail_path' => UploadedFile::fake()->image('video.jpg'),
        'video_source' => 'youtube', 'youtube_id' => 'https://youtu.be/M7lc1UVf-VE',
    ])->assertHasNoActionErrors();
    $video = GalleryVideo::sole();
    expect($video->youtube_id)->toBe('M7lc1UVf-VE')->and($video->video_path)->toBeNull();

    $videos->callAction(TestAction::make('edit')->table($video), [
        'video_source' => 'upload',
        'video_path' => UploadedFile::fake()->create('preview.mp4', 32, 'video/mp4'),
    ])->assertHasNoActionErrors();
    expect($video->refresh()->youtube_id)->toBeNull()->and($video->video_path)->not->toBeNull();
    Storage::disk('local')->assertExists($video->video_path);

    $videos->callAction(TestAction::make('edit')->table($video), [
        'video_source' => 'youtube', 'youtube_id' => 'https://example.test/watch?v=M7lc1UVf-VE',
    ])->assertHasActionErrors(['youtube_id'])->unmountAction();

    $videos->callAction(TestAction::make('edit')->table($video), [
        'video_source' => 'youtube', 'youtube_id' => 'https://www.youtube.com/shorts/M7lc1UVf-VE',
    ])->assertHasNoActionErrors();
    expect($video->refresh()->video_path)->toBeNull()->and($video->youtube_id)->toBe('M7lc1UVf-VE');

    $video->update(['published_at' => now()]);
    $this->withoutVite();
    foreach (['', '/en'] as $prefix) {
        $url = $prefix.'/videos/'.$video->slug;
        $this->get($url)->assertOk()
            ->assertSee('https://www.youtube.com/embed/M7lc1UVf-VE?playsinline=1&autoplay=1')
            ->assertDontSee($url.'/stream');
        $this->get($url.'/stream')->assertNotFound();
    }
});
