<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Enums\LegalCatalog;
use App\Filament\Resources\LegislationLookups\Schemas\LegislationLookupForm;
use App\Models\LegislationCategory;
use App\Models\LegislationDocumentType;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;

class ClassificationSelect
{
    public static function make(LegalCatalog $catalog, string $label, bool $type = false, bool $editable = false): Select
    {
        $model = $type ? $catalog->typeModel() : $catalog->categoryModel();
        $scope = fn (Builder $query): Builder => $query->where('catalog', $catalog->value);

        $select = Select::make($type ? $catalog->typeColumn() : $catalog->categoryColumn())
            ->label($label)
            ->relationship($type ? $catalog->typeRelationship() : $catalog->categoryRelationship(), 'name', modifyQueryUsing: $scope)
            ->getOptionLabelFromRecordUsing(fn (LegislationCategory|LegislationDocumentType $record): string => $record->name)
            ->searchable(['name->ar', 'name->en'])
            ->scopedExists(model: $model, column: 'id', modifyQueryUsing: $scope)
            ->createOptionForm(LegislationLookupForm::configure(...))
            ->createOptionAction(fn (Action $action): Action => $action->authorize(fn (): bool => Gate::allows('createForCatalog', [$model, $catalog])
            ))
            ->createOptionUsing(function (array $data) use ($model, $catalog): int {
                Gate::authorize('createForCatalog', [$model, $catalog]);

                return $model::create([...$data, 'catalog' => $catalog])->id;
            })
            ->required();

        if ($editable) {
            $select->editOptionForm(LegislationLookupForm::configure(...))
                ->editOptionAction(fn (Action $action): Action => $action->authorize(function (Select $component) use ($model, $catalog): bool {
                    $record = $component->getSelectedRecord();

                    return $record instanceof $model && $record->catalog === $catalog && Gate::allows('update', $record);
                }));
        }

        return $select;
    }
}
