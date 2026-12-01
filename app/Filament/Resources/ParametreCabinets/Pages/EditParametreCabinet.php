<?php

namespace App\Filament\Resources\ParametreCabinets\Pages;

use App\Filament\Resources\ParametreCabinets\ParametreCabinetResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditParametreCabinet extends EditRecord
{
    protected static string $resource = ParametreCabinetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
