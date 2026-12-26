<?php

namespace App\Filament\Resources\ElectronicServiceRequests;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\ElectronicServiceRequests\Pages\ListElectronicServiceRequests;
use App\Filament\Resources\ElectronicServiceRequests\Pages\ViewElectronicServiceRequest;
use App\Filament\Resources\ElectronicServiceRequests\Schemas\ElectronicServiceRequestInfolist;
use App\Filament\Resources\ElectronicServiceRequests\Tables\ElectronicServiceRequestsTable;
use App\Models\ElectronicServiceRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ElectronicServiceRequestResource extends Resource
{
    protected static bool $isDiscovered = false;

    protected static ?string $model = ElectronicServiceRequest::class;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::ElectronicServices;

    protected static ?int $navigationSort = 20;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $recordTitleAttribute = 'subject';

    public static function getModelLabel(): string
    {
        return __('Electronic service request');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Electronic service requests');
    }

    public static function infolist(Schema $schema): Schema
    {
        return ElectronicServiceRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ElectronicServiceRequestsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListElectronicServiceRequests::route('/'),
            'view' => ViewElectronicServiceRequest::route('/{record}'),
        ];
    }
}
