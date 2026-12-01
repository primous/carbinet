<?php

namespace App\Filament\Resources\MessageContacts\Schemas;

use App\Enums\ContactMessageStatus;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MessageContactInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Message reçu')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('nom')->label('Nom'),
                        TextEntry::make('telephone')->label('Téléphone'),
                        TextEntry::make('email')->label('Email'),
                        TextEntry::make('statut')
                            ->label('Statut')
                            ->badge()
                            ->formatStateUsing(fn ($state) => $state instanceof ContactMessageStatus ? $state->label() : (string) $state),
                        TextEntry::make('objet')->label('Objet')->columnSpanFull(),
                        TextEntry::make('message')->label('Contenu')->columnSpanFull(),
                    ]),
            ]);
    }
}
