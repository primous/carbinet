<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Diagnostic;
use App\Models\MessageContact;
use App\Models\RendezVous;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CabinetStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalDiagnostics = Diagnostic::query()->count();
        $urgentLeads = Diagnostic::query()->critique()->nouveau()->count();
        $pendingAppointments = RendezVous::query()->enAttente()->count();
        $unreadMessages = MessageContact::query()->nonLu()->count();
        $publishedArticles = Article::query()->published()->count();

        return [
            Stat::make('Leads à risque critique (< 50/100)', (string) $urgentLeads)
                ->description('Nouveaux bilans prioritaires à rappeler')
                ->color($urgentLeads > 0 ? 'warning' : 'success'),
            Stat::make('Diagnostics enregistrés', (string) $totalDiagnostics)
                ->description('Total des simulations effectuées')
                ->color('primary'),
            Stat::make('Rendez-vous en attente', (string) $pendingAppointments)
                ->description('Demandes à confirmer dans l\'agenda')
                ->color($pendingAppointments > 0 ? 'warning' : 'success'),
            Stat::make('Messages non lus · Articles SEO', "{$unreadMessages} / {$publishedArticles}")
                ->description('Boîte contact / guides publiés')
                ->color($unreadMessages > 0 ? 'warning' : 'gray'),
        ];
    }
}
