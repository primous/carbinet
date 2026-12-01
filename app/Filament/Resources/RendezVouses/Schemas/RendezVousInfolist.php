<?php

namespace App\Filament\Resources\RendezVouses\Schemas;

use App\Enums\AppointmentStatus;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RendezVousInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Consultation demandée')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('nom_complet')->label('Demandeur'),
                        TextEntry::make('telephone')->label('Téléphone'),
                        TextEntry::make('email')->label('Email')->placeholder('Non renseigné'),
                        TextEntry::make('pilier_ou_service')->label('Service'),
                        TextEntry::make('date_souhaitee')->label('Date')->date('d/m/Y'),
                        TextEntry::make('creneau')->label('Créneau'),
                        TextEntry::make('statut')
                            ->label('Statut')
                            ->badge()
                            ->formatStateUsing(fn ($state) => $state instanceof AppointmentStatus ? $state->label() : (string) $state),
                        TextEntry::make('diagnostic.score')->label('Score diagnostic')->suffix('/100')->placeholder('Aucun'),
                        TextEntry::make('message')->label('Message')->columnSpanFull()->placeholder('Aucun message'),
                        TextEntry::make('notes_internes')->label('Notes internes')->columnSpanFull()->placeholder('Aucune note'),
                    ]),
            ]);
    }
}
