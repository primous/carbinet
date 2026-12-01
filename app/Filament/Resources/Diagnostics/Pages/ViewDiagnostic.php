<?php

namespace App\Filament\Resources\Diagnostics\Pages;

use App\Filament\Resources\Diagnostics\DiagnosticResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDiagnostic extends ViewRecord
{
    protected static string $resource = DiagnosticResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
