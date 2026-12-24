<?php

namespace App\Filament\Resources\GazettePurchases\Pages;

use App\Enums\GazettePurchaseStatus;
use App\Filament\Resources\GazettePurchases\GazettePurchaseResource;
use App\Models\Admin;
use App\Models\GazettePurchase;
use App\Support\GazettePurchaseReview;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ViewGazettePurchase extends ViewRecord
{
    protected static string $resource = GazettePurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadTransferReceipt')->label(__('Download transfer receipt'))->authorize('view')
                ->visible(fn (GazettePurchase $record): bool => filled($record->transfer_receipt_path))
                ->action(function (GazettePurchase $record): StreamedResponse {
                    Gate::forUser(Filament::auth()->user())->authorize('view', $record);

                    $disk = Storage::disk('local');
                    $path = $record->transfer_receipt_path;
                    abort_if($path === null || ! $disk->exists($path), 404);

                    return $disk->download($path, 'transfer-receipt-'.basename($path), [
                        'Cache-Control' => 'no-store, private',
                        'X-Content-Type-Options' => 'nosniff',
                    ]);
                }),
            Action::make('approve')->label(__('Confirm transfer'))->authorize('update')
                ->visible(fn (GazettePurchase $record): bool => $record->status === GazettePurchaseStatus::Pending)
                ->requiresConfirmation()
                ->modalSubmitActionLabel(__('Confirm transfer'))
                ->modalDescription(__('Confirm only after checking the received amount and transfer reference.'))
                ->action(function (GazettePurchase $record): void {
                    if ($record->issue->downloadablePath() === null) {
                        Notification::make()->danger()->title(__('Upload the issue PDF before confirming the transfer.'))->send();

                        return;
                    }

                    try {
                        if ($this->review($record, GazettePurchaseStatus::Approved)) {
                            $this->sendInvoice($record);
                        }
                    } catch (UniqueConstraintViolationException) {
                        Notification::make()->danger()->title(__('This transfer reference has already been confirmed.'))->send();
                    }
                }),
            Action::make('reject')->label(__('Reject transfer'))->authorize('update')->color('danger')
                ->visible(fn (GazettePurchase $record): bool => $record->status === GazettePurchaseStatus::Pending)
                ->requiresConfirmation()
                ->action(fn (GazettePurchase $record) => $this->review($record, GazettePurchaseStatus::Rejected)),
            Action::make('sendInvoice')->label(__('Retry invoice email'))->authorize('update')
                ->visible(fn (GazettePurchase $record): bool => $record->status === GazettePurchaseStatus::Approved && $record->invoice_sent_at === null)
                ->action(fn (GazettePurchase $record) => $this->sendInvoice($record)),
        ];
    }

    private function review(GazettePurchase $purchase, GazettePurchaseStatus $decision): bool
    {
        $admin = Filament::auth()->user();
        abort_unless($admin instanceof Admin, 403);

        $updated = GazettePurchaseReview::decide($purchase, $admin, $decision);
        $purchase->refresh();
        if (! $updated) {
            Notification::make()->warning()->title(__('This transfer has already been reviewed.'))->send();
        } elseif ($decision === GazettePurchaseStatus::Rejected) {
            Notification::make()->success()->title(__('Transfer rejected'))->send();
        }

        return $updated;
    }

    private function sendInvoice(GazettePurchase $purchase): void
    {
        if (GazettePurchaseReview::sendInvoice($purchase)) {
            Notification::make()->success()->title(__('Invoice and download link sent'))->send();
        } else {
            Notification::make()->warning()->title(__('Transfer confirmed. The invoice email can be retried.'))->send();
        }

        $purchase->refresh();
    }
}
