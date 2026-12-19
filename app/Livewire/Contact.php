<?php

namespace App\Livewire;

use App\Enums\ContactSubject;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.site.layout')]
class Contact extends Component
{
    public string $full_name = '';

    public string $email = '';

    public string $phone = '';

    public string $subject = '';

    public string $message = '';

    #[Locked]
    public bool $sent = false;

    public function send(): void
    {
        $this->sent = false;

        foreach (['full_name', 'email', 'phone', 'message'] as $field) {
            $this->{$field} = trim($this->{$field});
        }

        $data = $this->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32', 'regex:/\A[+0-9٠-٩۰-۹ ().-]+\z/u'],
            'subject' => ['required', Rule::enum(ContactSubject::class)],
            'message' => ['required', 'string', 'max:5000'],
        ], messages: [
            'required' => __('website.contact.validation.required'),
            'email.email' => __('website.contact.validation.email'),
            'phone.regex' => __('website.contact.validation.phone'),
            'subject.enum' => __('website.contact.validation.subject'),
            'max' => __('website.contact.validation.max'),
        ], attributes: [
            'full_name' => __('website.contact.full_name'),
            'email' => __('website.contact.email'),
            'phone' => __('website.contact.phone'),
            'subject' => __('website.contact.subject'),
            'message' => __('website.contact.message'),
        ]);

        $message = RateLimiter::attempt('contact-message:'.request()->ip(), 5, fn (): ContactMessage => ContactMessage::create([
            ...$data,
            'phone' => $data['phone'] === '' ? null : $data['phone'],
        ]));

        if ($message === false) {
            $this->addError('submission', __('website.contact.rate_limit'));

            return;
        }

        $this->reset('full_name', 'email', 'phone', 'subject', 'message');
        $this->sent = true;
    }

    public function render(): View
    {
        $socialLinks = array_filter(Config::array('contact.social'), fn ($link): bool => is_array($link) && is_string($link['url'] ?? null) && filter_var($link['url'], FILTER_VALIDATE_URL) !== false
                && parse_url($link['url'], PHP_URL_SCHEME) === 'https',
        );

        return view('livewire.contact', [
            'subjects' => ContactSubject::cases(),
            'socialLinks' => $socialLinks,
        ])->title(__('website.contact.title'));
    }
}
