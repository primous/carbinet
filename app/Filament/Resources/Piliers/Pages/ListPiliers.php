<?php

namespace App\Filament\Resources\Piliers\Pages;

use App\Filament\Resources\Piliers\PilierResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPiliers extends ListRecords
{
    protected static string $resource = PilierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
