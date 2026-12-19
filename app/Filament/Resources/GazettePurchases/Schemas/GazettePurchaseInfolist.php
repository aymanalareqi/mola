<?php

namespace App\Filament\Resources\GazettePurchases\Schemas;

use App\Models\GazettePurchase;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GazettePurchaseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Gazette purchase'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('reference')->label(__('Purchase reference'))->copyable(),
                TextEntry::make('status')->label(__('Status'))->badge(),
                TextEntry::make('issue_title')->label(__('Gazette issue')),
                TextEntry::make('amount')->label(__('Price'))->state(fn (GazettePurchase $record): string => $record->amountLabel()),
                TextEntry::make('buyer_name')->label(__('Full name')),
                TextEntry::make('buyer_email')->label(__('Email address'))->copyable(),
                TextEntry::make('payment_method_name')->label(__('Payment method')),
                TextEntry::make('transfer_reference')->label(__('Transfer reference'))->copyable(),
                TextEntry::make('reviewed_at')->label(__('Reviewed at'))->dateTime()->placeholder('—'),
                TextEntry::make('invoice_sent_at')->label(__('Invoice sent at'))->dateTime()->placeholder('—'),
            ]),
        ]);
    }
}
