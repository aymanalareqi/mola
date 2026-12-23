<?php

namespace App\Models;

use App\Enums\ServiceRequestStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * @property ServiceRequestStatus $status
 * @property array<int, array{label: array<string, string>, type: string, value: string}>|null $answers
 */
#[Fillable(['full_name', 'email', 'phone', 'subject', 'message', 'locale', 'electronic_service_id', 'answers'])]
class ElectronicServiceRequest extends Model
{
    protected $attributes = ['status' => ServiceRequestStatus::Received->value];

    /** @return HasMany<ServiceRequestReply, $this> */
    public function replies(): HasMany
    {
        return $this->hasMany(ServiceRequestReply::class);
    }

    /** @return BelongsTo<ElectronicService, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(ElectronicService::class, 'electronic_service_id');
    }

    public function isConsultation(): bool
    {
        return $this->electronic_service_id === null || $this->service?->isConsultation() === true;
    }

    public function serviceTitle(): string
    {
        return $this->service->title ?? __('website.services.consultation');
    }

    public function downloadAttachment(int $field): StreamedResponse
    {
        $answer = $this->answers[$field] ?? null;
        $path = $answer['value'] ?? null;
        $disk = Storage::disk('local');
        abort_unless(($answer['type'] ?? null) === 'pdf' && is_string($path)
            && dirname($path) === 'service-request-attachments' && $disk->exists($path), 404);

        return $disk->download($path, "request-{$this->id}-attachment-".($field + 1).'.pdf', [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'no-store, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    protected function casts(): array
    {
        return ['status' => ServiceRequestStatus::class, 'answers' => 'array'];
    }
}
