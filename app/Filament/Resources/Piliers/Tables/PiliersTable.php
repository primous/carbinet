<?php

namespace App\Filament\Resources\Piliers\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PiliersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('ordre', 'asc')
            ->reorderable('ordre')
            ->columns([
                TextColumn::make('code')->label('Code')->badge()->color('primary')->sortable(),
                TextColumn::make('titre')->label('Titre')->searchable()->sortable(),
                TextColumn::make('services_count')->counts('services')->label('Services'),
                TextColumn::make('ordre')->label('Ordre')->sortable(),
            ])
            ->recordActions([
                EditAction::make()->label('Modifier'),
            ]);
    }
}
