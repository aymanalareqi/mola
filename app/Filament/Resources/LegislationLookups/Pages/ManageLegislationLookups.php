<?php

namespace App\Filament\Resources\LegislationLookups\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Enums\LegalCatalog;
use App\Filament\Resources\LegislationLookups\LegislationLookupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

abstract class ManageLegislationLookups extends ManageRecords
{
    use InteractsWithTranslatableColumns;

    /** @var class-string<LegislationLookupResource> */
    protected static string $resource;

    /** @return class-string<LegislationLookupResource> */
    public static function getResource(): string
    {
        return static::$resource;
    }

    public function getTabs(): array
    {
        $tabs = [];

        foreach (static::getResource()::visibleCatalogs() as $catalog) {
            $tabs[$catalog->value] = Tab::make($catalog->label());
        }

        return $tabs;
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    protected function modifyQueryWithActiveTab(Builder $query, bool $isResolvingRecord = false): Builder
    {
        $catalog = $this->activeCatalog();

        return $catalog === null ? $query->whereRaw('1 = 0') : $query->where('catalog', $catalog->value);
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->authorize(fn (): bool => ($catalog = $this->activeCatalog()) !== null
                    && Gate::allows('createForCatalog', [static::getResource()::getModel(), $catalog]))
                ->mutateDataUsing(function (array $data): array {
                    $catalog = $this->activeCatalog();
                    abort_if($catalog === null, 403);
                    Gate::authorize('createForCatalog', [static::getResource()::getModel(), $catalog]);

                    return [...$data, 'catalog' => $catalog];
                }),
        ];
    }

    private function activeCatalog(): ?LegalCatalog
    {
        $tab = $this->activeTab ?? $this->getDefaultActiveTab();

        return is_string($tab) && isset($this->getCachedTabs()[$tab]) ? LegalCatalog::from($tab) : null;
    }
}
