<?php

namespace App\Filament\Resources\LegalSections\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\LegalDocuments\LegalDocumentResource;
use App\Filament\Resources\LegalSections\LegalSectionResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListLegalSections extends ListRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = LegalSectionResource::class;

    protected function getHeaderActions(): array
    {
        $document = LegalDocumentResource::getEloquentQuery()->first();
        $settingsUrl = match (true) {
            $document === null => LegalDocumentResource::canCreate() ? LegalDocumentResource::getUrl('create') : null,
            LegalDocumentResource::canEdit($document) => LegalDocumentResource::getUrl('edit', ['record' => $document]),
            LegalDocumentResource::canView($document) => LegalDocumentResource::getUrl('view', ['record' => $document]),
            default => null,
        };

        return [
            Action::make('constitutionSettings')
                ->label(__('Constitution settings'))
                ->icon(Heroicon::OutlinedCog6Tooth)
                ->color('gray')
                ->url($settingsUrl)
                ->visible($settingsUrl !== null),
            CreateAction::make(),
        ];
    }
}
