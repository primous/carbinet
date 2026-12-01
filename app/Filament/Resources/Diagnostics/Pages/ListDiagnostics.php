<?php

namespace App\Filament\Resources\Diagnostics\Pages;

use App\Filament\Resources\Diagnostics\DiagnosticResource;
use App\Models\Diagnostic;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListDiagnostics extends ListRecords
{
    protected static string $resource = DiagnosticResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Exporter CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(function (): StreamedResponse {
                    return response()->streamDownload(function (): void {
                        $out = fopen('php://output', 'w');
                        fputcsv($out, ['ID', 'Prospect', 'Téléphone', 'Email', 'Profil', 'Score', 'Risque', 'Statut suivi', 'Date'], ';');

                        Diagnostic::query()->latest()->chunk(200, function ($rows) use ($out): void {
                            foreach ($rows as $row) {
                                fputcsv($out, [
                                    $row->id,
                                    $row->nom_prospect,
                                    $row->telephone,
                                    $row->email,
                                    $row->profil,
                                    $row->score,
                                    $row->niveau_risque->label(),
                                    $row->statut_suivi->label(),
                                    $row->created_at?->format('Y-m-d H:i'),
                                ], ';');
                            }
                        });

                        fclose($out);
                    }, 'ifs-diagnostics-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
                }),
            CreateAction::make()->label('Nouveau diagnostic'),
        ];
    }
}
