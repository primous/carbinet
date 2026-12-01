<?php

namespace App\Filament\Resources\Diagnostics;

use App\Filament\Resources\Diagnostics\Pages\CreateDiagnostic;
use App\Filament\Resources\Diagnostics\Pages\EditDiagnostic;
use App\Filament\Resources\Diagnostics\Pages\ListDiagnostics;
use App\Filament\Resources\Diagnostics\Pages\ViewDiagnostic;
use App\Filament\Resources\Diagnostics\Schemas\DiagnosticForm;
use App\Filament\Resources\Diagnostics\Schemas\DiagnosticInfolist;
use App\Filament\Resources\Diagnostics\Tables\DiagnosticsTable;
use App\Models\Diagnostic;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DiagnosticResource extends Resource
{
    protected static ?string $model = Diagnostic::class;

    protected static ?string $slug = 'diagnostics';

    protected static ?string $modelLabel = 'Diagnostic fiscal';

    protected static ?string $pluralModelLabel = 'Diagnostics & Leads';

    protected static ?string $navigationLabel = 'Diagnostics & Leads';

    protected static string|UnitEnum|null $navigationGroup = 'Acquisition & Leads';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static ?string $recordTitleAttribute = 'nom_prospect';

    public static function getNavigationBadge(): ?string
    {
        $urgentCount = Diagnostic::query()->critique()->nouveau()->count();

        return $urgentCount > 0 ? (string) $urgentCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return DiagnosticForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DiagnosticInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DiagnosticsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDiagnostics::route('/'),
            'create' => CreateDiagnostic::route('/create'),
            'view' => ViewDiagnostic::route('/{record}'),
            'edit' => EditDiagnostic::route('/{record}/edit'),
        ];
    }
}
