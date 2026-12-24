<?php

namespace App\Models;

use App\Support\PublicUrl;
use App\Support\ServiceRequestSubmission;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

/**
 * @phpstan-type RequestField array{label: array<string, string>, type: string, required: bool}
 *
 * @property array<array{label?: array<string, string|null>, label_ar?: string, label_en?: string|null, type: string, required: bool}>|null $request_fields
 */
#[Fillable(['slug', 'title', 'summary', 'description', 'icon_path', 'cover_path', 'sort_order', 'published', 'accepts_requests', 'request_fields'])]
class ElectronicService extends Model
{
    use HasTranslations;

    public const string CONSULTATION = 'legal-consultation';

    /** @var list<string> */
    public array $translatable = ['title', 'summary', 'description'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @param Builder<ElectronicService> $query */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('published', true);
    }

    public static function publishedConsultation(): ?self
    {
        return static::query()->published()->where('accepts_requests', true)->where('slug', self::CONSULTATION)->first();
    }

    public function isConsultation(): bool
    {
        return $this->slug === self::CONSULTATION;
    }

    public function publicUrl(): string
    {
        return $this->isConsultation()
            ? PublicUrl::route('services.consultation')
            : PublicUrl::route('services.show', ['service' => $this->slug]);
    }

    public function requestUrl(): string
    {
        return PublicUrl::route('services.apply', ['service' => $this->slug]);
    }

    /** @return list<RequestField> */
    public function requestFields(): array
    {
        return array_map(fn (array $field): array => [
            'label' => ServiceRequestSubmission::fieldTranslations($field),
            'type' => $field['type'],
            'required' => $field['required'],
        ], array_values($this->request_fields ?? []));
    }

    public function formVersion(): string
    {
        return hash('sha256', json_encode($this->requestFields(), JSON_THROW_ON_ERROR));
    }

    public function iconUrl(): string
    {
        if ($this->icon_path) {
            return Storage::disk('uploads')->url($this->icon_path);
        }

        $icon = match ($this->slug) {
            'notarization' => 'notarization-stamp.svg',
            'draft-law-review' => 'draft-law-review.svg',
            'legal-document-notarization' => 'legal-document-notarization.svg',
            self::CONSULTATION => 'legal-consultation.svg',
            default => 'scales.svg',
        };

        return asset('images/mola/site/services/'.$icon);
    }

    public function coverUrl(): ?string
    {
        return $this->cover_path ? Storage::disk('uploads')->url($this->cover_path) : null;
    }

    protected function casts(): array
    {
        return ['published' => 'boolean', 'accepts_requests' => 'boolean', 'request_fields' => 'array'];
    }
}
