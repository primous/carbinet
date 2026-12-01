<?php

namespace App\Filament\Resources\Diagnostics\Tables;

use App\Enums\DiagnosticFollowUpStatus;
use App\Enums\DiagnosticRiskLevel;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class DiagnosticsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                TextColumn::make('nom_prospect')
                    ->label('Prospect')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('telephone')
                    ->label('WhatsApp / Tél')
                    ->searchable(),
                TextColumn::make('profil')
                    ->label('Profil')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pme_societe', 'pme_sarl' => 'PME / Société',
                        'entrepreneur_liberal' => 'Entrepreneur / Libéral',
                        'particulier_patrimoine' => 'Particulier',
                        'projet_creation' => 'Projet de création',
                        'entreprise_individuelle' => 'Entreprise ind.',
                        'profession_liberale' => 'Prof. libérale',
                        'diaspora_particulier' => 'Diaspora',
                        default => $state,
                    })
                    ->sortable(),
                TextColumn::make('score')
                    ->label('Score')
                    ->suffix('/100')
                    ->sortable()
                    ->badge()
                    ->color(fn (int $state): string => $state < 50 ? 'warning' : ($state < 80 ? 'primary' : 'success')),
                TextColumn::make('niveau_risque')
                    ->label('Risque')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof DiagnosticRiskLevel ? $state->label() : (string) $state)
                    ->color(fn ($state): string => match ($state) {
                        DiagnosticRiskLevel::Critique => 'warning',
                        DiagnosticRiskLevel::Modere => 'primary',
                        default => 'success',
                    })
                    ->sortable(),
                TextColumn::make('statut_suivi')
                    ->label('Suivi')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof DiagnosticFollowUpStatus ? $state->label() : (string) $state)
                    ->color(fn ($state): string => match ($state) {
                        DiagnosticFollowUpStatus::Nouveau => 'warning',
                        DiagnosticFollowUpStatus::ConvertiRdv => 'success',
                        DiagnosticFollowUpStatus::Contacte => 'primary',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('niveau_risque')
                    ->label('Niveau de risque')
                    ->options(collect(DiagnosticRiskLevel::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])),
                SelectFilter::make('statut_suivi')
                    ->label('Statut de suivi')
                    ->options(collect(DiagnosticFollowUpStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])),
            ])
            ->recordActions([
                ViewAction::make()->label('Voir'),
                EditAction::make()->label('Modifier'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('marquerContactes')
                        ->label('Marquer comme contactés')
                        ->action(fn (Collection $records) => $records->each->update(['statut_suivi' => DiagnosticFollowUpStatus::Contacte])),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
