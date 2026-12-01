<?php

namespace App\Filament\Widgets;

use App\Enums\DiagnosticFollowUpStatus;
use App\Enums\DiagnosticRiskLevel;
use App\Filament\Resources\Diagnostics\DiagnosticResource;
use App\Models\Diagnostic;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UrgentLeadsTable extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Leads prioritaires — Risque critique ou nouveau suivi';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Diagnostic::query()
                    ->where(function ($query): void {
                        $query->where('niveau_risque', DiagnosticRiskLevel::Critique->value)
                            ->orWhere('statut_suivi', DiagnosticFollowUpStatus::Nouveau->value);
                    })
                    ->latest()
                    ->limit(8)
            )
            ->columns([
                TextColumn::make('nom_prospect')->label('Prospect')->searchable(),
                TextColumn::make('telephone')->label('Téléphone / WhatsApp'),
                TextColumn::make('score')
                    ->label('Score')
                    ->suffix('/100')
                    ->badge()
                    ->color(fn (int $state): string => $state < 50 ? 'warning' : 'primary'),
                TextColumn::make('niveau_risque')
                    ->label('Risque')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof DiagnosticRiskLevel ? $state->label() : (string) $state)
                    ->color(fn ($state): string => $state === DiagnosticRiskLevel::Critique ? 'warning' : 'primary'),
                TextColumn::make('created_at')->label('Soumis le')->dateTime('d/m/Y H:i'),
            ])
            ->recordActions([
                Action::make('ouvrir')
                    ->label('Ouvrir')
                    ->url(fn (Diagnostic $record): string => DiagnosticResource::getUrl('view', ['record' => $record])),
            ])
            ->paginated(false);
    }
}
