<?php

use App\Enums\MediaPostStatus;
use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\MinistryOverview\Pages\EditMinistryOverview;
use App\Filament\Resources\News\Pages\CreateNews;
use App\Filament\Resources\News\Pages\EditNews;
use App\Models\Admin;
use App\Models\ContentPage;
use App\Models\MediaPost;
use App\Models\Seo;
use App\Models\Setting;
use App\Support\SiteNavigation;
use Database\Seeders\SeoSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('uploads');
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Editor', 'email' => 'seo@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);
});

it('edits translated search metadata without changing the visible page title', function () {
    $page = ContentPage::create(['slug' => 'profile', 'title' => ['ar' => 'الصفحة', 'en' => 'Profile'], 'published' => true, 'summary' => ['ar' => 'وصف تلقائي']]);
    $this->get('/ministry/profile')->assertOk()->assertSee('name="description" content="وصف تلقائي"', false);
    Livewire::test(EditMinistryOverview::class, ['record' => $page->id])
        ->fillForm(['seo.title.ar' => 'عنوان مخصص', 'seo.title.en' => 'Custom metadata', 'seo.description.ar' => 'وصف مخصص', 'seo.keywords.ar' => ['عدن', 'قانون'], 'seo.og_image' => UploadedFile::fake()->image('share.png')])
        ->call('save')->assertHasNoFormErrors();
    $seo = Seo::sole();
    Storage::disk('uploads')->assertExists($seo->og_image);
    expect($page->refresh()->title)->toBe('الصفحة');
    $this->get('/ministry/profile?utm_source=test')->assertOk()
        ->assertSee('<title>عنوان مخصص |', false)->assertSee('name="keywords" content="عدن,قانون"', false)
        ->assertSee('property="og:description" content="وصف مخصص"', false)
        ->assertSee('property="og:image" content="'.url(Storage::disk('uploads')->url($seo->og_image)).'"', false)
        ->assertSee('rel="canonical" href="'.url('/ministry/profile').'"', false);
    $this->get('/en/ministry/profile')->assertOk()->assertSee('<title>Custom metadata |', false);
    Livewire::test(EditMinistryOverview::class, ['record' => $page->id])
        ->assertSet('data.seo.title.en', 'Custom metadata')
        ->fillForm(['seo.title.ar' => 'عنوان جديد'])->call('save')->assertHasNoFormErrors();
    expect($seo->refresh()->getTranslations('title'))->toEqual(['ar' => 'عنوان جديد', 'en' => 'Custom metadata']);
    $page->delete();
    expect(Seo::count())->toBe(0);
});

it('uses shared defaults and per-route overrides on both languages', function () {
    Livewire::test(SiteSettings::class)->set('data.seo.seo_pages', [
        ['route' => 'default', 'description' => ['ar' => 'وصف عام', 'en' => 'Generic description']],
        ['route' => 'news.index', 'title' => ['ar' => 'أخبار اليوم', 'en' => 'News today']],
        ['route' => 'home', 'title' => ['ar' => 'عنوان الرئيسية']],
    ])->call('save', 'seo')->assertHasNoErrors();
    $this->get('/news')->assertOk()->assertSee('<title>أخبار اليوم |', false);
    $this->get('/en/news')->assertOk()->assertSee('<title>News today |', false)->assertSee('name="description" content="Generic description"', false);
    $this->get('/')->assertOk()->assertSee('<title>عنوان الرئيسية |', false);
    $this->get('/search')->assertOk()->assertSee('noindex,follow');
});

it('creates and clears news SEO independently of the headline and cover', function () {
    Livewire::test(CreateNews::class)->fillForm([
        'title.ar' => 'خبر الوزارة',
        'body.ar' => 'التفاصيل',
        'slug' => 'seo-news',
        'status' => MediaPostStatus::Published->value,
        'published_at' => now()->subMinute()->toDateTimeString(),
        'cover_path' => UploadedFile::fake()->image('cover.jpg'),
        'seo.title.ar' => 'عنوان البحث',
    ])->call('create')->assertHasNoFormErrors();
    $post = MediaPost::sole();
    $this->get('/news/seo-news')->assertOk()->assertSee('<title>عنوان البحث |', false)
        ->assertSee('property="og:image" content="'.url(Storage::disk('uploads')->url($post->cover_path)).'"', false);
    Livewire::test(EditNews::class, ['record' => $post->id])
        ->fillForm(['seo.title.ar' => ''])->call('save')->assertHasNoFormErrors();
    expect(Seo::count())->toBe(0);
    $this->get('/news/seo-news')->assertOk()->assertSee('<title>خبر الوزارة |', false);
});

it('seeds every public section and preserves manual translations, keywords and images', function () {
    $page = ContentPage::create(['slug' => 'ministry-overview', 'title' => ['ar' => 'عن الوزارة', 'en' => 'About the ministry'], 'published' => true]);
    $page->seo()->create(['title' => ['ar' => 'عنوان يدوي'], 'og_image' => 'seo/custom.png']);
    Setting::saveGroup('seo', ['seo_pages' => [['route' => 'home', 'keywords' => ['en' => 'manual']]]]);
    $this->seed(SeoSeeder::class);
    $settings = Setting::where('key', 'seo_pages')->sole();
    $rows = collect($settings->value)->keyBy('route');
    $expected = array_filter(array_keys(SiteNavigation::defaultDestinations()), fn ($route) => ! str_starts_with($route, 'ministry.') && $route !== 'legislation.index');
    expect($rows->keys()->all())->toEqualCanonicalizing(['default', ...$expected]);
    Storage::disk('uploads')->assertExists($rows['default']['og_image']);
    expect($rows['home']['keywords']['en'])->toBe('manual');
    $seo = $page->seo()->sole();
    expect($seo->getTranslations('title'))->toEqual(['ar' => 'عنوان يدوي', 'en' => 'About the ministry'])
        ->and($seo->og_image)->toBe('seo/custom.png');
    $this->seed(SeoSeeder::class);
    expect($settings->fresh()->value)->toBe($settings->value)
        ->and(Seo::sole()->attributesToArray())->toEqual($seo->attributesToArray());
    $this->get('/en/news')->assertOk()->assertSee('property="og:title" content="Ministry news |', false)
        ->assertSee('seo/ministry.webp', false);
    Livewire::test(SiteSettings::class)->call('save', 'seo')->assertHasNoErrors();
    expect(collect($settings->fresh()->value)->firstWhere('route', 'home')['keywords']['en'])->toBe('manual');
});

it('keeps generated SEO titles within the editor limit and ignores preview copy', function () {
    $page = ContentPage::create(['slug' => 'long-page', 'title' => ['ar' => str_repeat('عنوان طويل ', 10)], 'summary' => ['ar' => 'محتوى تجريبي للمعاينة']]);
    $this->seed(SeoSeeder::class);
    expect(mb_strlen($page->seo->title))->toBeLessThanOrEqual(60)
        ->and($page->seo->description)->not->toContain('للمعاينة');
});
