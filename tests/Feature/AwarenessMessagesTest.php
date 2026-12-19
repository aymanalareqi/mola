<?php

use App\Enums\MediaPostStatus;
use App\Filament\Resources\AwarenessMessages\Pages\ManageAwarenessMessages;
use App\Models\Admin;
use App\Models\AwarenessMessage;
use App\Models\MediaPost;
use App\Models\Setting;
use Database\Seeders\AwarenessMessageSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    $this->withoutVite();
    Storage::fake();
});

it('links published homepage messages to localized detail pages with related messages', function (): void {
    $this->seed(AwarenessMessageSeeder::class);
    $message = AwarenessMessage::where('slug', 'how-to-find-legislation')->sole();
    $related = AwarenessMessage::where('slug', 'why-the-official-gazette')->sole();
    Storage::assertExists($message->cover_path);

    $draft = $message->replicate()->fill(['slug' => 'draft-message', 'title' => ['ar' => 'رسالة مسودة', 'en' => 'Draft message'], 'status' => MediaPostStatus::Draft]);
    $draft->save();
    $future = $message->replicate()->fill(['slug' => 'future-message', 'published_at' => now()->addDay()]);
    $future->save();

    $this->get('/en')->assertOk()
        ->assertSee('href="'.url('/en/awareness/'.$message->slug).'"', false)
        ->assertSeeText('How do you find legislation?')
        ->assertDontSee('data-awareness-carousel', false)
        ->assertDontSeeText('Draft message');
    $this->get('/awareness/'.$message->slug)->assertOk()
        ->assertSeeText('كيف تبحث عن تشريع؟')
        ->assertSeeText('مزيد من الرسائل التوعوية')
        ->assertSee('href="'.url('/awareness/'.$related->slug).'"', false);
    $this->get('/en/awareness/'.$message->slug)->assertOk()
        ->assertSee(Storage::url($message->cover_path), false)
        ->assertSeeText('Enter the name of the legislation')
        ->assertSee('href="'.url('/en').'#home-awareness-title"', false)
        ->assertSeeText('More awareness messages')
        ->assertSee('href="'.url('/en/awareness/'.$related->slug).'"', false)
        ->assertDontSee('<time ', false)
        ->assertDontSeeText('Draft message');
    $this->get('/awareness')->assertNotFound();
    $this->get('/en/awareness')->assertNotFound();
    $this->get('/awareness/'.$draft->slug)->assertNotFound();
    $this->get('/awareness/'.$future->slug)->assertNotFound();
    $this->get('/news/'.$message->slug)->assertNotFound();
});

it('includes every published awareness message in the homepage carousel when there are more than three', function (): void {
    $this->seed(AwarenessMessageSeeder::class);
    $fourth = AwarenessMessage::query()->firstOrFail()->replicate()->fill([
        'slug' => 'another-awareness-message',
        'title' => ['ar' => 'رسالة إضافية'],
        'published_at' => now(),
    ]);
    $fourth->save();

    $this->get('/')->assertOk()->assertSee('data-awareness-carousel', false)
        ->assertSee('aria-label="الرسالة التالية"', false)
        ->assertSeeTextInOrder(['رسالة إضافية', 'كيف تبحث عن تشريع؟', 'لماذا الجريدة الرسمية؟', 'مصادر قانونية موثوقة']);
    $this->get('/en')->assertOk()->assertSee('data-awareness-carousel', false)
        ->assertSee('aria-label="Next message"', false)
        ->assertSee('href="'.url('/en/awareness/another-awareness-message').'"', false);
});

it('gives awareness messages a separate resource and permissions for managing bilingual content', function (): void {
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $editor = Admin::create(['name' => 'Awareness editor', 'email' => 'awareness@example.test', 'password' => 'test-password']);
    $editor->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $editor->givePermissionTo(Permission::findOrCreate('ViewAny:MediaPost', Admin::GUARD));
    $this->actingAs($editor, Admin::GUARD)->get('/admin/awareness-messages')->assertForbidden();

    foreach (['ViewAny', 'View', 'Create', 'Update'] as $action) {
        $editor->givePermissionTo(Permission::findOrCreate($action.':AwarenessMessage', Admin::GUARD));
    }
    $this->get('/admin/awareness-messages')->assertOk();

    Livewire::test(ManageAwarenessMessages::class)->callAction('create', [
        'slug' => 'editor-message',
        'title' => ['ar' => 'رسالة من المحرر', 'en' => 'Editor message'],
        'summary' => ['ar' => 'الملخص'],
        'body' => ['ar' => 'النص الكامل', 'en' => 'The complete message'],
        'cover_path' => UploadedFile::fake()->image('message.jpg'),
        'status' => MediaPostStatus::Published->value,
        'published_at' => now()->subMinute()->toDateTimeString(),
    ])->assertHasNoActionErrors();

    $message = AwarenessMessage::sole();
    Storage::assertExists($message->cover_path);
    Livewire::test(ManageAwarenessMessages::class)
        ->mountAction(TestAction::make('view')->table($message))
        ->assertActionMounted(TestAction::make('view')->table($message))
        ->unmountAction()
        ->callAction(TestAction::make('edit')->table($message), ['title.en' => 'Updated editor message'])
        ->assertHasNoActionErrors();

    expect($message->fresh()->getTranslations('title'))->toBe(['ar' => 'رسالة من المحرر', 'en' => 'Updated editor message'])
        ->and(MediaPost::query()->news()->count())->toBe(0);
    $this->get('/en/awareness/'.$message->slug)->assertOk()->assertSeeText('Updated editor message');
});

it('imports previously configured homepage messages and preserves later edits when reseeded', function (): void {
    Setting::saveGroup('homepage', ['homepage_awareness' => [[
        'title' => ['ar' => 'رسالة سابقة', 'en' => 'Previous message'],
        'description' => ['ar' => 'تفاصيل سابقة', 'en' => 'Previous details'],
    ]]]);
    $this->seed(AwarenessMessageSeeder::class);
    $message = AwarenessMessage::sole();
    expect($message->getTranslation('body', 'en'))->toBe('Previous details');

    $message->setTranslation('title', 'en', 'Edited message')->save();
    $this->seed(AwarenessMessageSeeder::class);
    expect(AwarenessMessage::sole()->getTranslation('title', 'en'))->toBe('Edited message');
});
