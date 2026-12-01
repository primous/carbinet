<?php

namespace App\Filament\Resources\Piliers;

use App\Filament\Resources\Piliers\Pages\CreatePilier;
use App\Filament\Resources\Piliers\Pages\EditPilier;
use App\Filament\Resources\Piliers\Pages\ListPiliers;
use App\Filament\Resources\Piliers\Schemas\PilierForm;
use App\Filament\Resources\Piliers\Tables\PiliersTable;
use App\Models\Pilier;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PilierResource extends Resource
{
    protected static ?string $model = Pilier::class;

    protected static ?string $slug = 'piliers';

    protected static ?string $modelLabel = 'Pilier';

    protected static ?string $pluralModelLabel = 'Piliers d\'intervention';

    protected static ?string $navigationLabel = 'Piliers (01–03)';

    protected static string|UnitEnum|null $navigationGroup = 'Contenu & Offre';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $recordTitleAttribute = 'titre';

    public static function form(Schema $schema): Schema
    {
        return PilierForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PiliersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPiliers::route('/'),
            'create' => CreatePilier::route('/create'),
            'edit' => EditPilier::route('/{record}/edit'),
        ];
    }
}
