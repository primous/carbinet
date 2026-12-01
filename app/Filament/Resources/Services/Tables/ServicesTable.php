<?php

namespace App\Filament\Resources\Services\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('ordre', 'asc')
            ->reorderable('ordre')
            ->columns([
                TextColumn::make('pilier.code')->label('Pilier')->badge()->color('primary')->sortable(),
                TextColumn::make('titre')->label('Service')->searchable()->sortable(),
                TextColumn::make('slug')->label('Slug')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ordre')->label('Ordre')->sortable(),
                IconColumn::make('actif')->label('Actif')->boolean()->sortable(),
            ])
            ->filters([
                SelectFilter::make('pilier_id')->label('Pilier')->relationship('pilier', 'titre'),
                TernaryFilter::make('actif')->label('Statut actif'),
            ])
            ->recordActions([
                EditAction::make()->label('Modifier'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
