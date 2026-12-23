<?php

namespace App\Livewire;

use App\Models\ElectronicService;
use App\Models\ElectronicServiceRequest;
use App\Support\ServiceRequestAccess;
use App\Support\ServiceRequestSubmission;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.site.layout')]
class LegalConsultation extends Component
{
    public string $full_name = '';

    public string $email = '';

    public string $phone = '';

    public string $subject = '';

    public string $message = '';

    #[Locked]
    public bool $sent = false;

    #[Locked]
    public ?int $reference = null;

    #[Locked]
    public bool $linkSent = false;

    public function mount(): void
    {
        $service = ElectronicService::publishedConsultation();
        abort_unless($service !== null, 404);

        if ($service->requestFields() !== []) {
            $this->redirect($service->requestUrl());
        }
    }

    public function send(): void
    {
        $service = ElectronicService::publishedConsultation();
        abort_unless($service && $service->requestFields() === [], 404);

        if ($this->sent) {
            return;
        }

        foreach (['full_name', 'email', 'phone', 'subject', 'message'] as $field) {
            $this->{$field} = Str::trim($this->{$field});
        }

        $data = $this->validate(
            ServiceRequestSubmission::rules(),
            ServiceRequestSubmission::messages(),
            ServiceRequestSubmission::labels(consultation: true),
        );

        $saved = RateLimiter::attempt('consultation-request:'.request()->ip(), 5, fn (): ElectronicServiceRequest => ElectronicServiceRequest::create([
            ...$data,
            'phone' => $data['phone'] === '' ? null : $data['phone'],
            'locale' => app()->getLocale(),
            'electronic_service_id' => $service->id,
        ]));

        if ($saved === false) {
            $this->addError('submission', __('website.contact.rate_limit'));

            return;
        }

        $this->reset('full_name', 'email', 'phone', 'subject', 'message');
        $this->reference = $saved->getKey();
        $this->sent = true;
        $this->linkSent = ServiceRequestAccess::send($saved);
    }

    public function render(): View
    {
        $service = ElectronicService::publishedConsultation();
        abort_unless($service !== null, 404);

        return view('livewire.legal-consultation', ['service' => $service])->title($service->title);
    }
}
