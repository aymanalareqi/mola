<?php

namespace App\Http\Controllers;

use App\Enums\GazettePurchaseStatus;
use App\Models\GazetteIssue;
use App\Models\GazettePurchase;
use App\Models\PaymentMethod;
use App\Support\GazetteVerification;
use App\Support\PublicUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class GazettePurchaseController extends Controller
{
    public function redirectToPurchase(Request $request): RedirectResponse
    {
        $issue = $this->purchasableIssue($request);
        abort_unless(PaymentMethod::query()->available()->exists(), 404);

        return redirect(PublicUrl::route('gazette.index', ['issue' => $issue->slug, 'purchase' => 1]));
    }

    public function store(Request $request): RedirectResponse
    {
        $issue = $this->purchasableIssue($request);
        try {
            $data = $request->validate([
                'buyer_name' => ['required', 'string', 'max:150'],
                'buyer_email' => ['required', 'email:rfc', 'max:255'],
                'payment_method_id' => ['required', 'integer'],
                'transfer_reference' => ['required', 'string', 'max:100'],
                'transfer_receipt' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                'quote' => ['required', 'string', 'max:40'],
            ], attributes: [
                'buyer_name' => __('website.gazette.purchase.name'),
                'buyer_email' => __('website.contact.email'),
                'payment_method_id' => __('website.gazette.purchase.method'),
                'transfer_reference' => __('website.gazette.purchase.transfer_reference'),
                'transfer_receipt' => __('website.gazette.purchase.transfer_receipt'),
            ]);

            $method = PaymentMethod::query()->available()->whereKey($data['payment_method_id'])->first();
            if ($method === null) {
                throw ValidationException::withMessages(['payment_method_id' => __('website.gazette.purchase.method_unavailable')]);
            }
            if ($data['quote'] !== $issue->price.' '.$issue->currency_code) {
                throw ValidationException::withMessages(['quote' => __('website.gazette.purchase.price_changed')]);
            }
            if (! GazetteVerification::check($request)) {
                throw ValidationException::withMessages(['verification' => __('website.gazette.purchase.verification_failed')]);
            }

            $receiptPath = $data['transfer_receipt']->store('gazette/transfer-receipts', 'local');
            if ($receiptPath === false) {
                throw ValidationException::withMessages(['transfer_receipt' => __('website.gazette.purchase.transfer_receipt_failed')]);
            }
        } catch (ValidationException $exception) {
            throw $exception->errorBag('gazettePurchase')->redirectTo(PublicUrl::route('gazette.index', ['issue' => $issue->slug, 'purchase' => 1]));
        }

        try {
            $purchase = GazettePurchase::create([
                'reference' => (string) Str::uuid(),
                'gazette_issue_id' => $issue->id,
                'payment_method_id' => $method->id,
                'buyer_name' => $data['buyer_name'],
                'buyer_email' => $data['buyer_email'],
                'locale' => app()->getLocale(),
                'issue_title' => $issue->title,
                'payment_method_name' => $method->name,
                'amount' => $issue->price,
                'currency_code' => $issue->currency_code,
                'transfer_reference' => $data['transfer_reference'],
                'transfer_receipt_path' => $receiptPath,
            ]);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($receiptPath);

            throw $exception;
        }

        return redirect(PublicUrl::route('gazette.index', ['issue' => $issue->slug]), 303)
            ->with('gazette_purchase_receipt', [
                'issue_id' => $issue->getKey(),
                'reference' => $purchase->reference,
                'email' => $purchase->buyer_email,
            ]);
    }

    public function download(string $reference): StreamedResponse
    {
        $purchase = GazettePurchase::query()->where('reference', $reference)
            ->where('status', GazettePurchaseStatus::Approved)->firstOrFail();
        $path = $purchase->issue->downloadablePath();
        abort_if($path === null, 404);

        return Storage::disk('local')->download($path, 'gazette-'.$purchase->issue->id.'.pdf', [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'no-store, private',
            'Referrer-Policy' => 'no-referrer',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function purchasableIssue(Request $request): GazetteIssue
    {
        $issue = GazetteIssue::query()->published()->where('slug', $request->route('slug'))->firstOrFail();
        abort_unless($issue->canBePurchased(), 404);

        return $issue;
    }
}
