<?php

use App\Enums\MediaPostStatus;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Models\Admin;
use App\Models\Event;
use App\Models\MediaPost;
use Database\Seeders\EventExampleSeeder;
use Database\Seeders\NewsSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('shows only published events on the media listing and detail pages', function (): void {
    $this->withoutVite();

    $content = [
        'cover_path' => 'events/sample.webp',
        'body' => ['ar' => 'تفاصيل اللقاء', 'en' => 'Meeting details'],
        'status' => MediaPostStatus::Published,
        'published_at' => now()->subDay(),
    ];

    Event::create([...$content, 'slug' => 'public-event', 'title' => ['ar' => 'لقاء تدريبي', 'en' => 'Training meeting'], 'event_on' => '2026-11-26']);
    Event::create([...$content, 'slug' => 'other-event', 'title' => ['ar' => 'ورشة قانونية']]);
    Event::create([...$content, 'slug' => 'draft-event', 'title' => ['ar' => 'فعالية مسودة'], 'status' => MediaPostStatus::Draft]);
    Event::create([...$content, 'slug' => 'scheduled-event', 'title' => ['ar' => 'فعالية مجدولة'], 'published_at' => now()->addHour()]);
    MediaPost::create([...$content, 'slug' => 'news-only', 'title' => ['ar' => 'خبر مستقل']]);

    $this->get('/events')->assertOk()->assertSeeText('لقاء تدريبي')->assertSeeText('ورشة قانونية')
        ->assertSee('2026/11/26')->assertDontSeeText('خبر مستقل')
        ->assertDontSeeText('فعالية مسودة')->assertDontSeeText('فعالية مجدولة');
    $this->get('/en/events?q=training')->assertOk()->assertSeeText('Training meeting')->assertDontSeeText('ورشة قانونية');
    $this->get('/en/events?'.http_build_query(['q' => 'ورشة']))->assertOk()->assertSeeText('ورشة قانونية');
    $this->get('/en/events/public-event')->assertOk()->assertSeeText('Meeting details')
        ->assertSeeText('More events')->assertSeeText('ورشة قانونية')->assertDontSeeText('خبر مستقل')
        ->assertSee('href="'.url('/events/public-event').'"', false);
    $this->get('/news')->assertOk()->assertSee('href="'.url('/events').'"', false)->assertDontSeeText('لقاء تدريبي');

    foreach (['draft-event', 'scheduled-event', 'news-only'] as $slug) {
        $this->get('/events/'.$slug)->assertNotFound();
    }

    $this->get('/news/public-event')->assertNotFound();
});

it('manages events under their own permissions and keeps news records outside the event resource', function (): void {
    Storage::fake();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $admin = Admin::create(['name' => 'Event editor', 'email' => 'event-editor@example.test', 'password' => 'test-editor-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);
    $news = MediaPost::create([
        'slug' => 'outside-event-resource',
        'title' => ['ar' => 'خبر'],
        'body' => ['ar' => 'محتوى الخبر'],
        'cover_path' => 'news/sample.webp',
        'type' => MediaPost::TYPE_NEWS,
    ]);

    $admin->givePermissionTo(Permission::findOrCreate('ViewAny:MediaPost', Admin::GUARD));
    $this->get(EventResource::getUrl())->assertForbidden();
    $admin->givePermissionTo(Permission::findOrCreate('ViewAny:Event', Admin::GUARD));

    $this->get(EventResource::getUrl())->assertOk();
    Livewire::test(ListEvents::class)->assertActionHidden('create');
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));

    $this->get(EventResource::getUrl('create'))->assertOk()->assertSeeText(__('Event content'));
    Livewire::test(CreateEvent::class)->fillForm([
        'slug' => 'created-event',
        'title' => ['ar' => 'فعالية تجريبية', 'en' => 'Example event'],
        'body' => ['ar' => 'النص التجريبي'],
        'status' => MediaPostStatus::Published->value,
        'published_at' => now()->subMinute()->toDateTimeString(),
        'event_on' => '2026-11-26',
        'cover_path' => UploadedFile::fake()->image('event.jpg'),
    ])->call('create')->assertHasNoErrors();

    $event = Event::sole();
    Storage::assertExists($event->cover_path);
    expect($event->type)->toBe(MediaPost::TYPE_EVENT)
        ->and($event->event_on->toDateString())->toBe('2026-11-26');

    $viewUrl = EventResource::getUrl('view', ['record' => $event]);
    $editUrl = EventResource::getUrl('edit', ['record' => $event]);
    Livewire::test(ListEvents::class)->assertCanSeeTableRecords([$event])->assertCanNotSeeTableRecords([$news])
        ->assertSee($viewUrl)->assertSee($editUrl);
    $this->get($viewUrl)->assertOk()->assertSee('فعالية تجريبية');
    $this->get($editUrl)->assertOk()->assertSeeText(__('Publication'));
    $this->get(EventResource::getUrl('view', ['record' => $news]))->assertNotFound();
    Livewire::test(EditEvent::class, ['record' => $event->getRouteKey()])
        ->fillForm(['title.en' => 'Revised event'])->call('save')->assertHasNoErrors();

    expect($event->refresh()->getTranslations('title'))->toEqual(['ar' => 'فعالية تجريبية', 'en' => 'Revised event']);
});

it('keeps both example catalogs when the events are seeded first', function (): void {
    Storage::fake();
    $this->seed(EventExampleSeeder::class);
    $this->seed(NewsSeeder::class);
    $this->seed(NewsSeeder::class);

    expect(Event::count())->toBe(4)
        ->and(MediaPost::query()->news()->count())->toBe(4);
});
