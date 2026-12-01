<?php

namespace App\Filament\Resources\MessageContacts\Tables;

use App\Enums\ContactMessageStatus;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class MessageContactsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('nom')->label('Expéditeur')->searchable()->sortable(),
                TextColumn::make('telephone')->label('Téléphone')->searchable(),
                TextColumn::make('objet')->label('Objet')->searchable()->limit(45),
                TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof ContactMessageStatus ? $state->label() : (string) $state)
                    ->color(fn ($state): string => match ($state) {
                        ContactMessageStatus::NonLu => 'warning',
                        ContactMessageStatus::Traite => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('created_at')->label('Reçu le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(collect(ContactMessageStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])),
            ])
            ->recordActions([
                ViewAction::make()->label('Lire'),
                EditAction::make()->label('Traiter'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('marquerTraites')
                        ->label('Marquer comme traités')
                        ->action(fn (Collection $records) => $records->each->update(['statut' => ContactMessageStatus::Traite])),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
