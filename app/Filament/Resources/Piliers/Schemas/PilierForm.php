<?php

namespace App\Filament\Resources\Piliers\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PilierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pilier d\'intervention')
                    ->columns(2)
                    ->schema([
                        TextInput::make('code')->label('Code (01, 02, 03)')->required()->maxLength(10),
                        TextInput::make('ordre')->label('Ordre d\'affichage')->numeric()->default(1)->required(),
                        TextInput::make('titre')->label('Titre')->required()->maxLength(255)->columnSpanFull(),
                        Textarea::make('promesse')->label('Promesse dirigeant')->rows(3)->required()->columnSpanFull(),
                    ]),
            ]);
    }
}
