<?php

namespace App\Livewire;

use App\Actions\BookAppointmentAction;
use App\Models\Diagnostic;
use App\Models\Service;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

class AppointmentForm extends Component
{
    #[Validate('required|string|min:2|max:150', as: 'nom complet')]
    public string $nom_complet = '';

    #[Validate('required|string|min:6|max:40', as: 'téléphone / WhatsApp')]
    public string $telephone = '';

    #[Validate('nullable|email:rfc|max:150', as: 'adresse email')]
    public string $email = '';

    #[Validate('required|string|max:160', as: 'besoin principal')]
    public string $pilier_ou_service = 'conseil-fiscal';

    public ?int $diagnostic_id = null;

    public ?int $diagnosticScore = null;

    public ?string $diagnosticRisque = null;

    #[Validate('required|date|after_or_equal:today', as: 'date souhaitée')]
    public string $date_souhaitee = '';

    #[Validate('required|in:08h30 - 10h30,11h00 - 13h00,14h30 - 16h30,16h30 - 18h00', as: 'créneau')]
    public string $creneau = '08h30 - 10h30';

    #[Validate('nullable|string|max:2000', as: 'contexte ou message')]
    public string $message = '';

    public string $website = '';

    public bool $submitted = false;

    public ?string $rateLimitError = null;

    public function mount(): void
    {
        $requestedService = request()->query('service');
        if (is_string($requestedService) && $requestedService !== '') {
            $this->pilier_ou_service = $requestedService;
        }

        $requestedDiagnosticId = request()->query('diagnostic_id');
        if (is_numeric($requestedDiagnosticId)) {
            $diag = Diagnostic::query()->find((int) $requestedDiagnosticId);
            if ($diag !== null) {
                $this->applyDiagnostic($diag->id, $diag->score, $diag->niveau_risque->label(), $diag->nom_prospect, $diag->telephone, $diag->email);
            }
        } elseif ($latest = session('latest_diagnostic')) {
            $this->applyDiagnostic(
                $latest['id'] ?? null,
                $latest['score'] ?? null,
                $latest['risque'] ?? null,
                $latest['nom'] ?? null,
                $latest['telephone'] ?? null,
                $latest['email'] ?? null,
            );
        }

        if ($this->date_souhaitee === '') {
            $nextBusiness = now()->addDay();
            if ($nextBusiness->isSunday()) {
                $nextBusiness->addDay();
            }
            $this->date_souhaitee = $nextBusiness->toDateString();
        }
    }

    #[On('diagnostic-completed')]
    public function onDiagnosticCompleted(
        ?int $diagnosticId = null,
        ?int $score = null,
        ?string $risque = null,
        ?string $nom = null,
        ?string $telephone = null,
        ?string $email = null,
    ): void {
        $this->applyDiagnostic($diagnosticId, $score, $risque, $nom, $telephone, $email);
    }

    public function submit(BookAppointmentAction $action): void
    {
        $this->rateLimitError = null;

        if ($this->website !== '') {
            abort(422);
        }

        $rateKey = 'appointment:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $this->rateLimitError = "Trop de demandes envoyées. Merci de patienter {$seconds} secondes.";

            return;
        }
        RateLimiter::hit($rateKey, 60);

        $validated = $this->validate();
        $validated['diagnostic_id'] = $this->diagnostic_id;

        try {
            $action->execute($validated);
        } catch (ValidationException $e) {
            foreach ($e->errors() as $field => $messages) {
                $this->addError($field, $messages[0]);
            }

            return;
        }

        $this->submitted = true;
    }

    public function render()
    {
        // « Besoin principal » : les 10 services regroupés par pilier.
        $services = \App\Models\Pilier::query()
            ->ordered()
            ->with(['services' => fn ($query) => $query->actif()->ordered()])
            ->get()
            ->filter(fn ($pilier) => $pilier->services->isNotEmpty())
            ->mapWithKeys(fn ($pilier) => [
                'Pilier '.$pilier->code.' · '.$pilier->titre => $pilier->services->pluck('titre', 'slug')->all(),
            ])
            ->all();

        if ($services === []) {
            $services = [
                'conseil-fiscal' => 'Conseil fiscal',
                'comptabilite' => 'Comptabilité',
                'tenue-de-livres' => 'Tenue de livres',
                'droit-fiscal' => 'Droit fiscal',
            ];
        }

        return view('livewire.appointment-form', [
            'servicesOptions' => $services,
        ]);
    }

    private function applyDiagnostic(
        ?int $diagnosticId,
        ?int $score,
        ?string $risque,
        ?string $nom,
        ?string $telephone,
        ?string $email,
    ): void {
        $this->diagnostic_id = $diagnosticId;
        $this->diagnosticScore = $score;
        $this->diagnosticRisque = $risque;

        if (filled($nom) && $this->nom_complet === '') {
            $this->nom_complet = (string) $nom;
        }
        if (filled($telephone) && $this->telephone === '') {
            $this->telephone = (string) $telephone;
        }
        if (filled($email) && $this->email === '') {
            $this->email = (string) $email;
        }
        if ($this->message === '' && $score !== null) {
            $this->message = sprintf(
                'Suite à mon Diagnostic Express : score %d/100 (exposition %s). Je souhaite échanger sur mes 3 recommandations.',
                $score,
                mb_strtolower((string) $risque)
            );
        }
    }
}
