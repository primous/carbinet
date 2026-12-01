<?php

namespace App\Filament\Resources\ParametreCabinets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ParametreCabinetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Paramètre global du cabinet')
                    ->columns(2)
                    ->schema([
                        TextInput::make('cle')
                            ->label('Clé')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->disabled(fn ($record): bool => $record !== null)
                            ->maxLength(100),
                        Select::make('groupe')
                            ->label('Groupe')
                            ->options([
                                'coordonnees' => 'Coordonnées',
                                'notifications' => 'Notifications',
                                'reseaux' => 'Réseaux sociaux',
                                'contenu' => 'Contenus clés',
                                'general' => 'Général',
                            ])
                            ->required(),
                        Textarea::make('valeur')->label('Valeur')->rows(3)->columnSpanFull(),
                    ]),
            ]);
    }
}
