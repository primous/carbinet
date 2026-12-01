<?php

namespace App\Filament\Resources\Diagnostics\Pages;

use App\Filament\Resources\Diagnostics\DiagnosticResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditDiagnostic extends EditRecord
{
    protected static string $resource = DiagnosticResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
