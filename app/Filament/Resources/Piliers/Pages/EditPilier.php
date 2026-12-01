<?php

namespace App\Filament\Resources\Piliers\Pages;

use App\Filament\Resources\Piliers\PilierResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPilier extends EditRecord
{
    protected static string $resource = PilierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
