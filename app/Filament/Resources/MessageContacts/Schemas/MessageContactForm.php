<?php

namespace App\Filament\Resources\MessageContacts\Schemas;

use App\Enums\ContactMessageStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MessageContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Détails du message')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nom')->label('Expéditeur')->disabled(),
                        TextInput::make('telephone')->label('Téléphone')->disabled(),
                        TextInput::make('email')->label('Email')->disabled(),
                        Select::make('statut')
                            ->label('Statut de traitement')
                            ->options(collect(ContactMessageStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                            ->required(),
                        TextInput::make('objet')->label('Objet')->disabled()->columnSpanFull(),
                        Textarea::make('message')->label('Message')->rows(5)->disabled()->columnSpanFull(),
                    ]),
            ]);
    }
}
