<?php

namespace App\Filament\Resources\ParametreCabinets\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ParametreCabinetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('groupe', 'asc')
            ->columns([
                TextColumn::make('groupe')->label('Groupe')->badge()->color('primary')->sortable(),
                TextColumn::make('cle')->label('Clé')->searchable()->sortable(),
                TextColumn::make('valeur')->label('Valeur')->limit(65)->searchable(),
                TextColumn::make('updated_at')->label('Mis à jour')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('groupe')
                    ->label('Groupe')
                    ->options([
                        'coordonnees' => 'Coordonnées',
                        'notifications' => 'Notifications',
                        'reseaux' => 'Réseaux sociaux',
                        'contenu' => 'Contenus clés',
                        'general' => 'Général',
                    ]),
            ])
            ->recordActions([
                EditAction::make()->label('Modifier'),
            ]);
    }
}
