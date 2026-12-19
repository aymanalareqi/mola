{{ __('website.gazette.invoice.subject') }}

{{ __('website.gazette.invoice.confirmed', ['name' => $purchase->buyer_name]) }}

{{ __('website.gazette.invoice.reference', ['reference' => $purchase->reference]) }}
{{ __('website.gazette.invoice.issue', ['issue' => $purchase->issue_title]) }}
{{ __('website.gazette.invoice.amount', ['amount' => $purchase->amountLabel()]) }}
{{ __('website.gazette.invoice.method', ['method' => $purchase->payment_method_name]) }}
{{ __('website.gazette.invoice.date', ['date' => $purchase->reviewed_at?->format('Y-m-d')]) }}

{{ __('website.gazette.invoice.download') }}
{!! $downloadUrl !!}

{{ __('website.gazette.invoice.expiration') }}
