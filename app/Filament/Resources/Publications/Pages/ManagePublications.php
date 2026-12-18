<?php

namespace App\Filament\Resources\Publications\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Enums\PublicationType;
use App\Filament\Resources\Publications\PublicationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ManagePublications extends ManageRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = PublicationResource::class;

    public function getTabs(): array
    {
        $tabs = [];

        foreach (PublicationType::cases() as $type) {
            $tabs[$type->value] = Tab::make($type->getLabel())
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('type', $type->value));
        }

        return $tabs;
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->fillForm(fn (): array => [
                'type' => PublicationType::tryFrom($this->activeTab ?? '') ?? PublicationType::Research,
            ]),
        ];
    }
}
