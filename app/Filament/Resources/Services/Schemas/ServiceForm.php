<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Expertise du cabinet')
                    ->columns(2)
                    ->schema([
                        Select::make('pilier_id')
                            ->label('Pilier')
                            ->relationship('pilier', 'titre')
                            ->required(),
                        TextInput::make('ordre')->label('Ordre')->numeric()->default(1)->required(),
                        TextInput::make('titre')->label('Titre du service')->required()->maxLength(255),
                        TextInput::make('slug')->label('Slug URL')->required()->unique(ignoreRecord: true)->maxLength(255),
                        Textarea::make('resume')->label('Résumé (carte)')->rows(3)->required()->columnSpanFull(),
                        Textarea::make('description')->label('Description détaillée')->rows(6)->columnSpanFull(),
                        Toggle::make('actif')->label('Afficher sur le site')->default(true),
                    ]),
            ]);
    }
}
