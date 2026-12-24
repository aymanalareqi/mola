<?php

use App\Enums\ContactSubject;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\ContactMessages\Pages\ViewContactMessage;
use App\Livewire\Contact;
use App\Models\Admin;
use App\Models\ContactMessage;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('renders the bilingual contact page and links it in the website navigation', function (): void {
    $this->withoutVite();

    $this->get('/contact')->assertOk()
        ->assertSee('lang="ar" dir="rtl"', false)
        ->assertSeeText('أرسل لنا رسالة')
        ->assertSee('href="tel:+9672260551"', false);
    $this->get('/en/contact')->assertOk()
        ->assertSee('lang="en" dir="ltr"', false)
        ->assertSeeText('Send us a message')
        ->assertSee('href="'.url('/en/contact').'"', false)
        ->assertSee('mailto:media@mola-yemen.org');
    $this->get('/ar/contact')->assertRedirect('/contact');
    $this->get('/')->assertOk()->assertSee('href="'.url('/contact').'"', false);
});

it('validates and stores contact messages and limits repeated submissions', function (): void {
    RateLimiter::clear('contact-message:127.0.0.1');

    try {
        Livewire::test(Contact::class)->call('send')
            ->assertHasErrors(['full_name' => 'required', 'email' => 'required', 'subject' => 'required', 'message' => 'required']);

        $values = [
            'full_name' => '  Test Sender ',
            'email' => 'sender@example.test',
            'subject' => ContactSubject::Inquiry->value,
            'message' => 'A question for the ministry.',
        ];
        Livewire::test(Contact::class)->set([...$values, 'subject' => 'unlisted', 'phone' => 'letters'])->call('send')
            ->assertHasErrors(['subject', 'phone']);
        expect(ContactMessage::count())->toBe(0);

        Livewire::test(Contact::class)->set($values)->call('send')
            ->assertHasNoErrors()->assertSet('sent', true)->assertSet('message', '');

        $message = ContactMessage::sole();
        expect($message->full_name)->toBe('Test Sender')
            ->and($message->phone)->toBeNull()
            ->and($message->subject)->toBe(ContactSubject::Inquiry)
            ->and($message->handled_at)->toBeNull();

        for ($attempt = 0; $attempt < 4; $attempt++) {
            RateLimiter::hit('contact-message:127.0.0.1');
        }

        Livewire::test(Contact::class)->set($values)->call('send')
            ->assertHasErrors('submission')->assertSet('sent', false)->assertSet('message', $values['message']);
        expect(ContactMessage::count())->toBe(1);
    } finally {
        RateLimiter::clear('contact-message:127.0.0.1');
    }
});

it('keeps messages private and allows authorized admins to mark them as reviewed', function (): void {
    $record = ContactMessage::create([
        'full_name' => 'Private Sender',
        'email' => 'sender@example.test',
        'subject' => ContactSubject::Suggestion,
        'message' => '<strong>Literal message</strong>',
    ]);
    $admin = Admin::create([
        'name' => 'Contact reviewer',
        'email' => 'reviewer@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));

    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $this->withoutVite()->get('/contact')->assertOk()->assertDontSee('Private Sender');
    $this->actingAs($admin, Admin::GUARD)->get(ContactMessageResource::getUrl())->assertForbidden();

    foreach (['ViewAny:ContactMessage', 'View:ContactMessage'] as $permission) {
        $admin->givePermissionTo(Permission::findOrCreate($permission, Admin::GUARD));
    }

    $this->get(ContactMessageResource::getUrl())->assertOk()->assertSee('Private Sender');
    $this->get(ContactMessageResource::getUrl('view', ['record' => $record]))->assertOk()
        ->assertSee('&lt;strong&gt;Literal message&lt;/strong&gt;', false)
        ->assertSeeText(__('Awaiting review'))
        ->assertSeeText(__('Sender'));
    Livewire::test(ViewContactMessage::class, ['record' => $record->getKey()])->assertActionHidden('markReviewed');
    expect($record->fresh()->handled_at)->toBeNull();

    $admin->givePermissionTo(Permission::findOrCreate('Update:ContactMessage', Admin::GUARD));
    Livewire::test(ViewContactMessage::class, ['record' => $record->getKey()])->callAction('markReviewed')
        ->assertHasNoActionErrors()->assertActionHidden('markReviewed')
        ->assertSeeText(__('Reviewed'))->assertDontSeeText(__('Awaiting review'));
    expect($record->fresh()->handled_at)->not->toBeNull();
});
