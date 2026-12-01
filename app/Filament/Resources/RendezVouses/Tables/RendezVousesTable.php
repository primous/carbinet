<?php

namespace App\Filament\Resources\RendezVouses\Tables;

use App\Enums\AppointmentStatus;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class RendezVousesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('date_souhaitee', 'asc')
            ->columns([
                TextColumn::make('nom_complet')->label('Client')->searchable()->sortable(),
                TextColumn::make('telephone')->label('Téléphone')->searchable(),
                TextColumn::make('pilier_ou_service')->label('Expertise')->searchable()->sortable(),
                TextColumn::make('diagnostic.score')->label('Score diag.')->suffix('/100')->placeholder('—'),
                TextColumn::make('date_souhaitee')->label('Date')->date('d/m/Y')->sortable(),
                TextColumn::make('creneau')->label('Créneau'),
                TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof AppointmentStatus ? $state->label() : (string) $state)
                    ->color(fn ($state): string => match ($state) {
                        AppointmentStatus::EnAttente => 'warning',
                        AppointmentStatus::Confirme => 'success',
                        AppointmentStatus::Reprogramme => 'primary',
                        AppointmentStatus::Annule => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(collect(AppointmentStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])),
            ])
            ->recordActions([
                ViewAction::make()->label('Voir'),
                EditAction::make()->label('Gérer'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('confirmerSelection')
                        ->label('Confirmer les rendez-vous')
                        ->action(fn (Collection $records) => $records->each->update(['statut' => AppointmentStatus::Confirme])),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
