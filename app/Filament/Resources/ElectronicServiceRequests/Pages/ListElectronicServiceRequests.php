<?php

namespace App\Filament\Resources\ElectronicServiceRequests\Pages;

use App\Filament\Resources\ElectronicServiceRequests\ElectronicServiceRequestResource;
use App\Models\ElectronicService;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListElectronicServiceRequests extends ListRecords
{
    protected static string $resource = ElectronicServiceRequestResource::class;

    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make(__('All'))];
        $services = ElectronicService::query()->orderBy('sort_order')->orderBy('id')->get(['id', 'slug', 'title']);

        foreach ($services as $service) {
            $tabs['service-'.$service->id] = Tab::make($service->title)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where(
                    fn (Builder $query): Builder => $query->where('electronic_service_id', $service->id)
                        ->when($service->isConsultation(), fn (Builder $query): Builder => $query->orWhereNull('electronic_service_id')),
                ));
        }

        return $tabs;
    }
}
