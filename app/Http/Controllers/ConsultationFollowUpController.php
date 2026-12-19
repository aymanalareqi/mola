<?php

namespace App\Http\Controllers;

use App\Models\ConsultationRequest;
use App\Support\ConsultationAccess;
use App\Support\PublicUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConsultationFollowUpController extends Controller
{
    public function followUp(): Response
    {
        return $this->privateView('services.consultation-follow-up');
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $reference = $request->input('reference');
        if (is_string($reference)) {
            $digits = array_combine(mb_str_split('٠١٢٣٤٥٦٧٨٩۰۱۲۳۴۵۶۷۸۹'), str_split('01234567890123456789'));
            $request->merge(['reference' => strtr(Str::trim($reference), $digits)]);
        }

        $data = $request->validate([
            'reference' => ['required', 'integer', 'min:1'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
        ], messages: [
            'required' => __('website.contact.validation.required'),
            'reference.integer' => __('website.consultation.invalid_reference'),
            'reference.min' => __('website.consultation.invalid_reference'),
            'email.email' => __('website.contact.validation.email'),
            'max' => __('website.contact.validation.max'),
        ], attributes: [
            'reference' => __('website.consultation.reference_label'),
            'email' => __('website.contact.email'),
        ]);

        if (RateLimiter::attempt('consultation-recovery-ip:'.$request->ip(), 8, fn () => true, 300)) {
            defer(function () use ($data): void {
                $consultation = ConsultationRequest::find($data['reference']);

                if ($consultation && hash_equals(Str::lower($consultation->email), Str::lower($data['email']))) {
                    RateLimiter::attempt('consultation-recovery:'.$consultation->getKey(), 3, fn () => ConsultationAccess::send($consultation), 900);
                }
            });
        }

        return redirect(PublicUrl::route($this->trackingPrefix().'follow-up'), 303)
            ->with('access_requested', true);
    }

    public function access(Request $request): Response
    {
        $token = $request->query('token');

        return $this->privateView('services.consultation-access', [
            'reference' => (int) $request->route('consultation'),
            'token' => is_string($token) && strlen($token) === 64 ? $token : '',
        ]);
    }

    public function redeem(Request $request): RedirectResponse
    {
        $reference = (int) $request->route('consultation');
        if (! ConsultationAccess::consume($reference, $request->input('token'))) {
            return redirect(PublicUrl::route($this->trackingPrefix().'follow-up'), 303)
                ->with('link_unavailable', true)->header('Referrer-Policy', 'no-referrer');
        }

        $request->session()->regenerate(destroy: true);
        $request->session()->put("consultation_access.{$reference}", now()->addHour()->timestamp);

        return redirect($this->conversationUrl($reference), 303)->header('Referrer-Policy', 'no-referrer');
    }

    public function conversation(Request $request): Response|RedirectResponse
    {
        $consultation = $this->authorizedConsultation($request);
        if (! $consultation) {
            return redirect(PublicUrl::route($this->trackingPrefix().'follow-up'), 303);
        }

        return $this->privateView('services.consultation-conversation', [
            'consultation' => $consultation,
            'replies' => $consultation->replies()->orderByDesc('id')->simplePaginate(25)->fragment('consultation-conversation'),
        ]);
    }

    public function reply(Request $request): RedirectResponse
    {
        $consultation = $this->authorizedConsultation($request);
        if (! $consultation) {
            return redirect(PublicUrl::route($this->trackingPrefix().'follow-up'), 303);
        }

        $message = $request->input('message');
        if (is_string($message)) {
            $request->merge(['message' => Str::trim($message)]);
        }

        $data = $request->validate(['message' => ['required', 'string', 'max:5000']], messages: [
            'required' => __('website.contact.validation.required'),
            'max' => __('website.contact.validation.max'),
        ], attributes: [
            'message' => __('website.consultation.reply'),
        ]);

        $sent = RateLimiter::attempt('consultation-reply:'.$consultation->getKey(), 10, fn () => $consultation->replies()->create($data));

        return redirect($this->conversationUrl($consultation->getKey()).'#consultation-conversation', 303)
            ->with('reply_sent', $sent !== false);
    }

    public function attachment(Request $request): StreamedResponse
    {
        $consultation = $this->authorizedConsultation($request);
        abort_unless($consultation, 404);

        return $consultation->downloadAttachment((int) $request->route('field'));
    }

    private function trackingPrefix(): string
    {
        return request()->routeIs('services.request-*', 'services.localized.request-*')
            ? 'services.request-' : 'services.consultation-';
    }

    private function conversationUrl(int $reference): string
    {
        return PublicUrl::route($this->trackingPrefix().'conversation', ['consultation' => $reference]);
    }

    private function authorizedConsultation(Request $request): ?ConsultationRequest
    {
        $reference = (int) $request->route('consultation');

        return $request->session()->get("consultation_access.{$reference}", 0) > now()->timestamp
            ? ConsultationRequest::find($reference) : null;
    }

    private function privateView(string $view, array $data = []): Response
    {
        return response()->view($view, [...$data, 'tracking' => $this->trackingPrefix()], 200, [
            'Cache-Control' => 'no-store, private',
            'Referrer-Policy' => 'no-referrer',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
