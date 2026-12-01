<?php

namespace App\Filament\Resources\Articles\Tables;

use App\Enums\ArticleStatus;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('image_couverture')->label('Visuel')->disk('public')->circular(),
                TextColumn::make('titre')->label('Titre')->searchable()->sortable()->limit(55),
                TextColumn::make('categorie')->label('Catégorie')->badge()->color('primary')->sortable(),
                TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof ArticleStatus ? $state->label() : (string) $state)
                    ->color(fn ($state): string => $state === ArticleStatus::Publie ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('published_at')->label('Publication')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(collect(ArticleStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])),
                SelectFilter::make('categorie')
                    ->label('Catégorie')
                    ->options([
                        'Conformité DGI' => 'Conformité DGI',
                        'Fiscalité PME' => 'Fiscalité PME',
                        'Droit des affaires' => 'Droit des affaires',
                        'Diaspora & Investissement' => 'Diaspora & Investissement',
                    ]),
            ])
            ->recordActions([
                EditAction::make()->label('Éditer'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publierSelection')
                        ->label('Publier la sélection')
                        ->action(fn (Collection $records) => $records->each->update([
                            'statut' => ArticleStatus::Publie,
                            'published_at' => now(),
                        ])),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
