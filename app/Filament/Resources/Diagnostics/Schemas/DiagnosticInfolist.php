<?php

namespace App\Filament\Resources\Diagnostics\Schemas;

use App\Enums\DiagnosticRiskLevel;
use App\Support\DiagnosticQuestions;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DiagnosticInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identité du prospect')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('nom_prospect')->label('Nom complet'),
                        TextEntry::make('telephone')->label('Téléphone / WhatsApp'),
                        TextEntry::make('email')->label('Email')->placeholder('Non renseigné'),
                        TextEntry::make('profil')
                            ->label('Statut & Structure')
                            ->formatStateUsing(fn ($state) => DiagnosticQuestions::labelFor('profil', $state)),
                        TextEntry::make('score')->label('Score')->suffix(' / 100'),
                        TextEntry::make('niveau_risque')
                            ->label('Exposition')
                            ->badge()
                            ->formatStateUsing(fn ($state) => $state instanceof DiagnosticRiskLevel ? $state->label() : (string) $state)
                            ->color(fn ($state): string => match ($state) {
                                DiagnosticRiskLevel::Critique => 'warning',
                                DiagnosticRiskLevel::Modere => 'primary',
                                default => 'success',
                            }),
                    ]),
                Section::make('Réponses au diagnostic')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('reponses_json.comptabilite_declarations')
                            ->label('Tenue comptable & Déclarations')
                            ->placeholder('—')
                            ->formatStateUsing(fn ($state) => DiagnosticQuestions::labelFor('comptabilite_declarations', $state)),
                        TextEntry::make('reponses_json.strategie_optimisation')
                            ->label("Stratégie d'optimisation")
                            ->placeholder('—')
                            ->formatStateUsing(fn ($state) => DiagnosticQuestions::labelFor('strategie_optimisation', $state)),
                        TextEntry::make('reponses_json.objectif_prioritaire')
                            ->label('Objectif prioritaire')
                            ->placeholder('—')
                            ->formatStateUsing(fn ($state) => DiagnosticQuestions::labelFor('objectif_prioritaire', $state)),
                    ]),
                Section::make('Recommandations générées')
                    ->schema([
                        TextEntry::make('recommandations_json')
                            ->label('Plan d\'action prioritaire')
                            ->listWithLineBreaks(),
                    ]),
            ]);
    }
}
