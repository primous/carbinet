<?php

namespace Tests\Feature;

use App\Enums\DiagnosticFollowUpStatus;
use App\Enums\DiagnosticRiskLevel;
use App\Livewire\AppointmentForm;
use App\Livewire\ContactForm;
use App\Livewire\DiagnosticWizard;
use App\Models\Diagnostic;
use App\Models\MessageContact;
use App\Notifications\HighRiskDiagnosticNotification;
use App\Notifications\NewAppointmentNotification;
use App\Notifications\NewContactMessageNotification;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class FormsAndBusinessRulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_diagnostic_wizard_computes_server_score_and_notifies_on_high_risk(): void
    {
        Notification::fake();

        Livewire::test(DiagnosticWizard::class)
            ->set('profil', 'pme_societe')
            ->set('comptabilite_declarations', 'aucune_structure')
            ->set('strategie_optimisation', 'crainte')
            ->set('objectif_prioritaire', 'securiser')
            ->set('nom_prospect', 'Jean-Luc Agossa')
            ->set('telephone', '+229 01 97 00 11 22')
            ->set('email', 'jl.agossa@entreprise.bj')
            ->call('submit')
            ->assertSet('submitted', true)
            ->assertSet('score', 26)
            ->assertSet('niveauRisque', DiagnosticRiskLevel::Critique->value);

        $diagnostic = Diagnostic::query()->where('nom_prospect', 'Jean-Luc Agossa')->first();
        $this->assertNotNull($diagnostic);
        $this->assertSame(26, $diagnostic->score);
        $this->assertSame(DiagnosticRiskLevel::Critique, $diagnostic->niveau_risque);
        $this->assertCount(3, $diagnostic->recommandations_json);

        Notification::assertSentOnDemand(HighRiskDiagnosticNotification::class);
    }

    public function test_diagnostic_http_post_validates_honeypot_and_rate_limit(): void
    {
        Notification::fake();

        // Honeypot rempli -> rejeté
        $this->post('/diagnostic', [
            'profil' => 'pme_societe',
            'comptabilite_declarations' => 'a_jour_verifie',
            'strategie_optimisation' => 'revisee_annuellement',
            'objectif_prioritaire' => 'reduire',
            'nom_prospect' => 'Bot Test',
            'telephone' => '+229 01 00 00 00',
            'website' => 'https://spam.example',
        ])->assertSessionHasErrors('website');

        // 5 envois autorisés, 6e bloqué par RateLimiter
        for ($i = 1; $i <= 5; $i++) {
            $this->post('/diagnostic', [
                'profil' => 'pme_societe',
                'comptabilite_declarations' => 'a_jour_verifie',
                'strategie_optimisation' => 'revisee_annuellement',
                'objectif_prioritaire' => 'reduire',
                'nom_prospect' => "Dirigeant {$i}",
                'telephone' => '+229 01 96 24 20 24',
            ])->assertRedirect(route('diagnostic'));
        }

        $this->post('/diagnostic', [
            'profil' => 'pme_societe',
            'comptabilite_declarations' => 'a_jour_verifie',
            'strategie_optimisation' => 'revisee_annuellement',
            'objectif_prioritaire' => 'reduire',
            'nom_prospect' => 'Dirigeant 6',
            'telephone' => '+229 01 96 24 20 24',
        ])->assertSessionHasErrors('nom_prospect');
    }

    public function test_appointment_links_diagnostic_and_enforces_business_hours(): void
    {
        Notification::fake();

        $diagnostic = Diagnostic::factory()->create([
            'score' => 42,
            'niveau_risque' => DiagnosticRiskLevel::Critique,
            'statut_suivi' => DiagnosticFollowUpStatus::Nouveau,
        ]);

        $nextSunday = Carbon::now()->next(Carbon::SUNDAY)->toDateString();
        $nextSaturday = Carbon::now()->next(Carbon::SATURDAY)->toDateString();
        $nextMonday = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        // Dimanche interdit
        Livewire::test(AppointmentForm::class)
            ->set('nom_complet', 'Koffi Mensah')
            ->set('telephone', '+229 01 96 11 22 33')
            ->set('pilier_ou_service', 'conseil-fiscal')
            ->set('date_souhaitee', $nextSunday)
            ->set('creneau', '08h30 - 10h30')
            ->call('submit')
            ->assertHasErrors('date_souhaitee');

        // Samedi après-midi interdit
        Livewire::test(AppointmentForm::class)
            ->set('nom_complet', 'Koffi Mensah')
            ->set('telephone', '+229 01 96 11 22 33')
            ->set('pilier_ou_service', 'conseil-fiscal')
            ->set('date_souhaitee', $nextSaturday)
            ->set('creneau', '14h30 - 16h30')
            ->call('submit')
            ->assertHasErrors('creneau');

        // Lundi valide avec diagnostic_id -> convertit le diagnostic
        Livewire::withQueryParams(['diagnostic_id' => $diagnostic->id])
            ->test(AppointmentForm::class)
            ->set('nom_complet', 'Koffi Mensah')
            ->set('telephone', '+229 01 96 11 22 33')
            ->set('pilier_ou_service', 'droit-fiscal')
            ->set('date_souhaitee', $nextMonday)
            ->set('creneau', '08h30 - 10h30')
            ->call('submit')
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('rendez_vous', [
            'nom_complet' => 'Koffi Mensah',
            'diagnostic_id' => $diagnostic->id,
        ]);
        $this->assertSame(DiagnosticFollowUpStatus::ConvertiRdv, $diagnostic->fresh()->statut_suivi);

        Notification::assertSentOnDemand(NewAppointmentNotification::class);
    }

    public function test_contact_form_validates_saves_and_rate_limits(): void
    {
        Notification::fake();

        Livewire::test(ContactForm::class)
            ->set('nom', 'Nadège Zinsou')
            ->set('telephone', '+229 01 95 00 11 22')
            ->set('email', 'invalide-email')
            ->set('objet', 'Demande de devis')
            ->set('message', 'Court')
            ->call('submit')
            ->assertHasErrors(['email', 'message']);

        Livewire::test(ContactForm::class)
            ->set('nom', 'Nadège Zinsou')
            ->set('telephone', '+229 01 95 00 11 22')
            ->set('email', 'nadege@exemple.bj')
            ->set('objet', 'Demande de devis comptable')
            ->set('message', 'Bonjour, nous souhaitons un accompagnement annuel pour notre SARL.')
            ->call('submit')
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('messages_contact', [
            'email' => 'nadege@exemple.bj',
            'objet' => 'Demande de devis comptable',
        ]);
        $this->assertSame(1, MessageContact::query()->where('email', 'nadege@exemple.bj')->count());

        Notification::assertSentOnDemand(NewContactMessageNotification::class);
    }
}
