<?php

namespace App\Filament\Resources\Diagnostics\Schemas;

use App\Enums\DiagnosticFollowUpStatus;
use App\Enums\DiagnosticRiskLevel;
use App\Support\DiagnosticQuestions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DiagnosticForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Prospect & Coordonnées')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nom_prospect')
                            ->label('Nom complet')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('telephone')
                            ->label('Téléphone / WhatsApp')
                            ->required()
                            ->maxLength(40),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(150),
                        Select::make('profil')
                            ->label('Profil juridique')
                            ->options(collect(DiagnosticQuestions::STEPS[1]['options'])->mapWithKeys(fn ($o, $k) => [$k => $o['title']])->all() + [
                                // Anciennes réponses (diagnostics antérieurs)
                                'pme_sarl' => 'PME / PMI (SARL, SA, SAS)',
                                'entreprise_individuelle' => 'Entreprise individuelle',
                                'profession_liberale' => 'Profession libérale',
                                'diaspora_particulier' => 'Diaspora / Investisseur',
                            ])
                            ->required(),
                    ]),
                Section::make('Scoring & Suivi commercial')
                    ->columns(3)
                    ->schema([
                        TextInput::make('score')
                            ->label('Score /100')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->required(),
                        Select::make('niveau_risque')
                            ->label('Niveau de risque')
                            ->options(collect(DiagnosticRiskLevel::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                            ->required(),
                        Select::make('statut_suivi')
                            ->label('Statut de suivi')
                            ->options(collect(DiagnosticFollowUpStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                            ->required(),
                        TagsInput::make('recommandations_json')
                            ->label('Recommandations')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
