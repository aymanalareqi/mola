<?php

namespace App\Filament\Resources\Laws\Pages;

use App\Filament\Resources\Laws\LawResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLaw extends CreateRecord
{
    /** @var class-string<LawResource> */
    protected static string $resource = LawResource::class;

    /** @return class-string<LawResource> */
    public static function getResource(): string
    {
        return static::$resource;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['catalog'] = static::getResource()::getCatalog();

        return $data;
    }
}
