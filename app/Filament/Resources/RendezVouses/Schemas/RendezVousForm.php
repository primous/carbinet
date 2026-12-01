<?php

namespace App\Filament\Resources\RendezVouses\Schemas;

use App\Enums\AppointmentStatus;
use App\Models\Service;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RendezVousForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Demandeur')
                    ->columns(3)
                    ->schema([
                        TextInput::make('nom_complet')->label('Nom complet')->required()->maxLength(150),
                        TextInput::make('telephone')->label('Téléphone / WhatsApp')->required()->maxLength(40),
                        TextInput::make('email')->label('Email')->email()->maxLength(150),
                    ]),
                Section::make('Planification & Qualification')
                    ->columns(2)
                    ->schema([
                        Select::make('pilier_ou_service')
                            ->label('Expertise / Service')
                            ->options(fn () => Service::query()->ordered()->pluck('titre', 'slug')->all())
                            ->searchable()
                            ->required(),
                        Select::make('diagnostic_id')
                            ->label('Diagnostic rattaché')
                            ->relationship('diagnostic', 'nom_prospect')
                            ->searchable()
                            ->nullable(),
                        DatePicker::make('date_souhaitee')->label('Date souhaitée')->required(),
                        Select::make('creneau')
                            ->label('Créneau')
                            ->options([
                                '08h30 - 10h30' => '08h30 – 10h30',
                                '11h00 - 13h00' => '11h00 – 13h00',
                                '14h30 - 16h30' => '14h30 – 16h30',
                                '16h30 - 18h00' => '16h30 – 18h00',
                            ])
                            ->required(),
                        Select::make('statut')
                            ->label('Statut')
                            ->options(collect(AppointmentStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                            ->required(),
                        Textarea::make('message')->label('Message du client')->rows(3)->columnSpanFull(),
                        Textarea::make('notes_internes')->label('Notes internes cabinet')->rows(3)->columnSpanFull(),
                    ]),
            ]);
    }
}
