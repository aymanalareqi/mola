<?php

namespace App\Http\Controllers;

use App\Enums\ServiceRequestFieldType;
use App\Models\ElectronicService;
use App\Models\ElectronicServiceRequest;
use App\Support\ServiceRequestAccess;
use App\Support\ServiceRequestSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/** @phpstan-import-type RequestField from ElectronicService */
class ElectronicServiceRequestController extends Controller
{
    public function create(Request $request): Response
    {
        return response()->view('services.apply', ['service' => $this->service($request)], 200, [
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $service = $this->service($request);
        if ($request->input('form_version') !== $service->formVersion()) {
            return redirect($service->requestUrl(), 303)->withErrors(['submission' => __('website.service_requests.form_changed')]);
        }

        $rules = ServiceRequestSubmission::rules();
        $labels = ServiceRequestSubmission::labels($service->isConsultation());
        $fields = $service->requestFields();

        foreach ($fields as $index => $field) {
            $labels["answers.{$index}"] = ServiceRequestSubmission::fieldLabel($field);
            $rules["answers.{$index}"] = [
                $field['required'] ? 'required' : 'nullable',
                ...match (ServiceRequestFieldType::from($field['type'])) {
                    ServiceRequestFieldType::Text => ['string', 'max:255'],
                    ServiceRequestFieldType::Textarea => ['string', 'max:5000'],
                    ServiceRequestFieldType::Pdf => ['file', 'mimes:pdf', 'extensions:pdf', 'max:5120'],
                },
            ];
        }

        $data = $request->validate($rules, ServiceRequestSubmission::messages(), $labels);
        $submission = RateLimiter::attempt('consultation-request:'.$request->ip(), 5,
            fn (): ElectronicServiceRequest => $this->save($service, $data, $fields));

        if ($submission === false) {
            return redirect($service->requestUrl(), 303)->withInput()
                ->withErrors(['submission' => __('website.contact.rate_limit')]);
        }

        return redirect($service->requestUrl(), 303)->with('service_request_receipt', [
            'reference' => $submission->id,
            'link_sent' => ServiceRequestAccess::send($submission),
        ]);
    }

    private function service(Request $request): ElectronicService
    {
        return ElectronicService::query()->published()->where('accepts_requests', true)
            ->where('slug', $request->route('service'))->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<RequestField>  $fields
     */
    private function save(ElectronicService $service, array $data, array $fields): ElectronicServiceRequest
    {
        $paths = [];
        $answers = [];

        try {
            foreach ($fields as $position => $field) {
                $value = $data['answers'][$position] ?? null;
                if ($value instanceof UploadedFile) {
                    $value = $value->store('service-request-attachments', 'local');
                    if ($value === false) {
                        throw new RuntimeException('Unable to store a service request attachment.');
                    }
                    $paths[] = $value;
                }

                if (filled($value)) {
                    $answers[$position] = [
                        'label' => $field['label'],
                        'type' => $field['type'],
                        'value' => $value,
                    ];
                }
            }

            unset($data['answers']);

            return ElectronicServiceRequest::create([
                ...$data,
                'electronic_service_id' => $service->id,
                'locale' => app()->getLocale(),
                'answers' => $answers,
            ]);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($paths);

            throw $exception;
        }
    }
}
