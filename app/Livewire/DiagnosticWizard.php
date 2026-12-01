<?php

namespace App\Livewire;

use App\Actions\RunDiagnosticAction;
use App\Support\CabinetSettings;
use App\Support\DiagnosticQuestions;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;

class DiagnosticWizard extends Component
{
    /** Affichage en carte à 2 volets (accueil) : volet sombre de progression + volet questionnaire. */
    public bool $split = false;

    public int $step = 1;

    public bool $submitted = false;

    // Réponses — valeurs et libellés : App\Support\DiagnosticQuestions
    public string $profil = 'pme_societe';

    public string $comptabilite_declarations = 'a_jour_verifie';

    public string $strategie_optimisation = 'revisee_annuellement';

    public string $objectif_prioritaire = 'securiser';

    #[Validate('required|string|min:2|max:150', as: 'nom complet')]
    public string $nom_prospect = '';

    #[Validate('required|string|min:6|max:40', as: 'téléphone / WhatsApp')]
    public string $telephone = '';

    #[Validate('nullable|email:rfc|max:150', as: 'adresse email')]
    public string $email = '';

    public string $website = '';

    public ?int $diagnosticId = null;

    public int $score = 0;

    public string $niveauRisque = 'maitrise';

    public string $niveauRisqueLabel = 'Maîtrisé';

    /**
     * @var list<string>
     */
    public array $recommandations = [];

    public ?string $rateLimitError = null;

    public function nextStep(): void
    {
        $this->rateLimitError = null;

        $field = DiagnosticQuestions::field($this->step);
        $this->validate([$field => ['required', Rule::in(DiagnosticQuestions::values($this->step))]]);

        if ($this->step < 4) {
            $this->step++;
        }
    }

    public function previousStep(): void
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function submit(RunDiagnosticAction $action): void
    {
        $this->rateLimitError = null;

        if ($this->website !== '') {
            abort(422);
        }

        $rateKey = 'diagnostic:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $this->rateLimitError = "Trop de tentatives. Merci de patienter {$seconds} secondes avant de relancer le bilan.";

            return;
        }
        RateLimiter::hit($rateKey, 60);

        $validated = $this->validate();
        $validated += $this->validate([
            'profil' => ['required', Rule::in(DiagnosticQuestions::values(1))],
            'comptabilite_declarations' => ['required', Rule::in(DiagnosticQuestions::values(2))],
            'strategie_optimisation' => ['required', Rule::in(DiagnosticQuestions::values(3))],
            'objectif_prioritaire' => ['required', Rule::in(DiagnosticQuestions::values(4))],
        ]);
        $diagnostic = $action->execute($validated);

        $this->diagnosticId = $diagnostic->id;
        $this->score = $diagnostic->score;
        $this->niveauRisque = $diagnostic->niveau_risque->value;
        $this->niveauRisqueLabel = $diagnostic->niveau_risque->label();
        $this->recommandations = $diagnostic->recommandations_json ?? [];
        $this->submitted = true;

        session()->put('latest_diagnostic', [
            'id' => $diagnostic->id,
            'score' => $diagnostic->score,
            'risque' => $diagnostic->niveau_risque->label(),
            'nom' => $diagnostic->nom_prospect,
            'telephone' => $diagnostic->telephone,
            'email' => $diagnostic->email,
        ]);

        $this->dispatch(
            'diagnostic-completed',
            diagnosticId: $diagnostic->id,
            score: $diagnostic->score,
            risque: $diagnostic->niveau_risque->label(),
            nom: $diagnostic->nom_prospect,
            telephone: $diagnostic->telephone,
            email: $diagnostic->email,
        );
    }

    public function resetWizard(): void
    {
        $this->step = 1;
        $this->submitted = false;
        $this->diagnosticId = null;
        $this->rateLimitError = null;
    }

    public function getWhatsappUrlProperty(): string
    {
        $number = CabinetSettings::get('whatsapp', '2290196242024');
        $text = sprintf(
            'Bonjour Cabinet IFS, je viens de réaliser mon Diagnostic Fiscal Express (#%d) : score %d/100 (niveau %s). Nom : %s. Je souhaite échanger sur mes 3 recommandations.',
            $this->diagnosticId ?? 0,
            $this->score,
            $this->niveauRisqueLabel,
            $this->nom_prospect
        );

        return 'https://wa.me/'.$number.'?text='.rawurlencode($text);
    }

    public function render()
    {
        return view('livewire.diagnostic-wizard');
    }
}
