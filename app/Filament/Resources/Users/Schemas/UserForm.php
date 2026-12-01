<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Compte collaborateur')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Nom complet')->required()->maxLength(255),
                        TextInput::make('email')->label('Email')->email()->required()->unique(ignoreRecord: true)->maxLength(255),
                        Select::make('role')
                            ->label('Rôle')
                            ->options(collect(UserRole::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                            ->required(),
                        TextInput::make('password')
                            ->label('Mot de passe')
                            ->password()
                            ->revealable()
                            ->required(fn ($record): bool => $record === null)
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->minLength(8),
                        Toggle::make('actif')->label('Accès actif')->default(true),
                    ]),
            ]);
    }
}
