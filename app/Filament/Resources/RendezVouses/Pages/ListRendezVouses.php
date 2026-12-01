<?php

namespace App\Filament\Resources\RendezVouses\Pages;

use App\Filament\Resources\RendezVouses\RendezVousResource;
use App\Models\RendezVous;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListRendezVouses extends ListRecords
{
    protected static string $resource = RendezVousResource::class;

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
                        fputcsv($out, ['ID', 'Nom complet', 'Téléphone', 'Email', 'Service', 'Diagnostic ID', 'Date souhaitée', 'Créneau', 'Statut'], ';');

                        RendezVous::query()->latest()->chunk(200, function ($rows) use ($out): void {
                            foreach ($rows as $row) {
                                fputcsv($out, [
                                    $row->id,
                                    $row->nom_complet,
                                    $row->telephone,
                                    $row->email,
                                    $row->pilier_ou_service,
                                    $row->diagnostic_id,
                                    $row->date_souhaitee?->format('Y-m-d'),
                                    $row->creneau,
                                    $row->statut->label(),
                                ], ';');
                            }
                        });

                        fclose($out);
                    }, 'ifs-rendez-vous-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
                }),
            CreateAction::make()->label('Nouveau rendez-vous'),
        ];
    }
}
