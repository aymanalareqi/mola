@use(App\Support\ServiceRequestSubmission)

@php($requestRecord = $getRecord())

<dl class="grid gap-4 sm:grid-cols-2">
    @foreach ($requestRecord->answers ?? [] as $position => $answer)
        <div class="min-w-0">
            <dt class="font-medium">{{ ServiceRequestSubmission::fieldLabel($answer) }}</dt>
            <dd class="mt-1 wrap-break-word">
                @if ($answer['type'] === 'pdf')
                    <a href="{{ route('filament.admin.service-requests.attachment', ['serviceRequest' => $requestRecord->id, 'field' => $position]) }}" class="text-primary-600 underline">{{ __('Download attachment') }}</a>
                @else
                    <span dir="auto" class="whitespace-pre-wrap">{{ $answer['value'] }}</span>
                @endif
            </dd>
        </div>
    @endforeach
</dl>

