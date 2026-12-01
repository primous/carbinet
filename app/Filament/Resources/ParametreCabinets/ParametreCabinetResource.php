<?php

namespace App\Filament\Resources\ParametreCabinets;

use App\Filament\Resources\ParametreCabinets\Pages\CreateParametreCabinet;
use App\Filament\Resources\ParametreCabinets\Pages\EditParametreCabinet;
use App\Filament\Resources\ParametreCabinets\Pages\ListParametreCabinets;
use App\Filament\Resources\ParametreCabinets\Schemas\ParametreCabinetForm;
use App\Filament\Resources\ParametreCabinets\Tables\ParametreCabinetsTable;
use App\Models\ParametreCabinet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ParametreCabinetResource extends Resource
{
    protected static ?string $model = ParametreCabinet::class;

    protected static ?string $slug = 'parametres';

    protected static ?string $modelLabel = 'Paramètre';

    protected static ?string $pluralModelLabel = 'Paramètres du cabinet';

    protected static ?string $navigationLabel = 'Paramètres du cabinet';

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $recordTitleAttribute = 'cle';

    // Remplacé dans le menu par la page « Contenu du site » (reste accessible par URL).
    protected static bool $shouldRegisterNavigation = false;

    public static function form(Schema $schema): Schema
    {
        return ParametreCabinetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ParametreCabinetsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParametreCabinets::route('/'),
            'create' => CreateParametreCabinet::route('/create'),
            'edit' => EditParametreCabinet::route('/{record}/edit'),
        ];
    }
}
