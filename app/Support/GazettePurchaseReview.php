<?php

namespace App\Support;

use App\Enums\GazettePurchaseStatus;
use App\Mail\GazetteInvoiceMail;
use App\Models\Admin;
use App\Models\GazettePurchase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class GazettePurchaseReview
{
    public static function decide(GazettePurchase $purchase, Admin $admin, GazettePurchaseStatus $decision): bool
    {
        return GazettePurchase::query()->whereKey($purchase->id)->where('status', GazettePurchaseStatus::Pending)
            ->update([
                'status' => $decision,
                'confirmed_transfer_reference' => $decision === GazettePurchaseStatus::Approved && filled($purchase->transfer_reference)
                    ? Str::upper($purchase->transfer_reference) : null,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]) === 1;
    }

    public static function sendInvoice(GazettePurchase $purchase): bool
    {
        return Cache::lock('gazette-invoice:'.$purchase->id, 120)->get(function () use ($purchase): bool {
            $purchase->refresh();
            if ($purchase->status !== GazettePurchaseStatus::Approved || $purchase->issue->downloadablePath() === null) {
                return false;
            }
            if ($purchase->invoice_sent_at !== null) {
                return true;
            }

            $downloadUrl = URL::temporarySignedRoute('gazette.purchases.download', now()->addDays(7), [
                'reference' => $purchase->reference,
            ]);

            try {
                Mail::to($purchase->buyer_email)->locale($purchase->locale)->send(new GazetteInvoiceMail($purchase, $downloadUrl));
            } catch (TransportExceptionInterface $exception) {
                report($exception);

                return false;
            }

            $purchase->forceFill(['invoice_sent_at' => now()])->save();

            return true;
        });
    }
}
