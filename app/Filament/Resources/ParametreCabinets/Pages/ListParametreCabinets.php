<?php

namespace App\Filament\Resources\ParametreCabinets\Pages;

use App\Filament\Resources\ParametreCabinets\ParametreCabinetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListParametreCabinets extends ListRecords
{
    protected static string $resource = ParametreCabinetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
