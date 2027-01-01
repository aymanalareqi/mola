<?php

namespace App\Filament\Resources\GazettePurchases\Schemas;

use App\Models\GazettePurchase;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GazettePurchaseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Group::make()->columnSpan(['lg' => 2])->schema([
                Section::make(__('Gazette purchase'))->columns(2)->schema([
                    TextEntry::make('issue_title')->label(__('Gazette issue'))->columnSpanFull(),
                    TextEntry::make('reference')->label(__('Purchase reference'))->copyable(),
                    TextEntry::make('status')->label(__('Status'))->badge(),
                ]),
                Section::make(__('Payment details'))->key('transferDetails')->columns(2)->schema([
                    TextEntry::make('amount')->label(__('Price'))->state(fn (GazettePurchase $record): string => $record->amountLabel()),
                    TextEntry::make('payment_method_name')->label(__('Payment method'))->state(fn (GazettePurchase $record): string => $record->paymentLabel()),
                    TextEntry::make('transfer_reference')->label(__('Payment reference'))->copyable()->visible(fn (GazettePurchase $record): bool => filled($record->transfer_reference)),
                    TextEntry::make('transfer_receipt_path')->label(__('Bank deposit receipt'))->formatStateUsing(fn (): string => __('Receipt attached'))
                        ->placeholder(__('No deposit receipt attached')),
                ])->footerActions([self::downloadTransferReceipt()]),
            ]),
            Group::make()->schema([
                Section::make(__('Buyer information'))->compact()->schema([
                    TextEntry::make('buyer_name')->label(__('Full name')),
                    TextEntry::make('buyer_email')->label(__('Email address'))->copyable(),
                ]),
                Section::make(__('Review and invoice'))->compact()->schema([
                    TextEntry::make('reviewed_at')->label(__('Reviewed at'))->dateTime('j M Y · H:i')->placeholder('—'),
                    TextEntry::make('invoice_sent_at')->label(__('Invoice sent at'))->dateTime('j M Y · H:i')->placeholder('—'),
                ]),
            ]),
        ]);
    }

    private static function downloadTransferReceipt(): Action
    {
        return Action::make('downloadTransferReceipt')->label(__('Download deposit receipt'))->authorize('view')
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
            });
    }
}
