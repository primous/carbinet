<?php

namespace App\Filament\Resources\RendezVouses;

use App\Filament\Resources\RendezVouses\Pages\CreateRendezVous;
use App\Filament\Resources\RendezVouses\Pages\EditRendezVous;
use App\Filament\Resources\RendezVouses\Pages\ListRendezVouses;
use App\Filament\Resources\RendezVouses\Pages\ViewRendezVous;
use App\Filament\Resources\RendezVouses\Schemas\RendezVousForm;
use App\Filament\Resources\RendezVouses\Schemas\RendezVousInfolist;
use App\Filament\Resources\RendezVouses\Tables\RendezVousesTable;
use App\Models\RendezVous;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RendezVousResource extends Resource
{
    protected static ?string $model = RendezVous::class;

    protected static ?string $slug = 'rendez-vous';

    protected static ?string $modelLabel = 'Rendez-vous';

    protected static ?string $pluralModelLabel = 'Agenda & Rendez-vous';

    protected static ?string $navigationLabel = 'Agenda & Rendez-vous';

    protected static string|UnitEnum|null $navigationGroup = 'Acquisition & Leads';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $recordTitleAttribute = 'nom_complet';

    public static function getNavigationBadge(): ?string
    {
        $pending = RendezVous::query()->enAttente()->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return RendezVousForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RendezVousInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RendezVousesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRendezVouses::route('/'),
            'create' => CreateRendezVous::route('/create'),
            'view' => ViewRendezVous::route('/{record}'),
            'edit' => EditRendezVous::route('/{record}/edit'),
        ];
    }
}
