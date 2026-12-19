<?php

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewContactMessage extends ViewRecord
{
    protected static string $resource = ContactMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('markReviewed')
                ->label(__('Mark as reviewed'))
                ->icon(Heroicon::OutlinedCheck)
                ->authorize('update')
                ->visible(fn (ContactMessage $record): bool => $record->handled_at === null)
                ->action(fn (ContactMessage $record) => $record->markReviewed())
                ->successNotificationTitle(__('Message reviewed')),
        ];
    }
}
