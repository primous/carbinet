<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\UserRole;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable()->sortable(),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('role')
                    ->label('Rôle')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof UserRole ? $state->label() : (string) $state)
                    ->color(fn ($state): string => $state === UserRole::SuperAdmin ? 'primary' : 'gray')
                    ->sortable(),
                IconColumn::make('actif')->label('Actif')->boolean()->sortable(),
                TextColumn::make('last_login_at')->label('Dernière connexion')->dateTime('d/m/Y H:i')->placeholder('Jamais')->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Rôle')
                    ->options(collect(UserRole::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])),
                TernaryFilter::make('actif')->label('Compte actif'),
            ])
            ->recordActions([
                EditAction::make()->label('Modifier'),
            ]);
    }
}
