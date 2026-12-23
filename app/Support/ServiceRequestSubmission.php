<?php

namespace App\Support;

class ServiceRequestSubmission
{
    /**
     * @param  array<string, mixed>  $field
     * @return array<string, string>
     */
    public static function fieldTranslations(array $field): array
    {
        $labels = $field['label'] ?? ['ar' => $field['label_ar'] ?? null, 'en' => $field['label_en'] ?? null];

        return array_filter($labels, fn ($label): bool => is_string($label) && filled($label));
    }

    /** @param array<string, mixed> $field */
    public static function fieldLabel(array $field): string
    {
        $labels = self::fieldTranslations($field);

        return $labels[app()->getLocale()] ?? $labels['ar'] ?? '';
    }

    /** @return array<string, list<string>> */
    public static function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32', 'regex:/\A[+0-9٠-٩۰-۹ ().-]+\z/u'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    /** @return array<string, string> */
    public static function messages(): array
    {
        return [
            'required' => __('website.contact.validation.required'),
            'email.email' => __('website.contact.validation.email'),
            'phone.regex' => __('website.contact.validation.phone'),
            'max.string' => __('website.contact.validation.max'),
            'answers.*.mimes' => __('website.service_requests.invalid_pdf'),
            'answers.*.extensions' => __('website.service_requests.invalid_pdf'),
            'answers.*.max' => __('website.service_requests.pdf_size'),
        ];
    }

    /** @return array<string, string> */
    public static function labels(bool $consultation = false): array
    {
        return [
            'full_name' => __('website.contact.full_name'),
            'email' => __('website.contact.email'),
            'phone' => __('website.contact.phone'),
            'subject' => __($consultation ? 'website.services.subject' : 'website.service_requests.subject'),
            'message' => __($consultation ? 'website.services.message' : 'website.service_requests.details'),
        ];
    }
}
