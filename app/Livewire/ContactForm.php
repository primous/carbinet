<?php

namespace App\Livewire;

use App\Actions\SendContactMessageAction;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ContactForm extends Component
{
    #[Validate('required|string|min:2|max:150', as: 'nom')]
    public string $nom = '';

    #[Validate('required|string|min:6|max:40', as: 'téléphone')]
    public string $telephone = '';

    #[Validate('required|email:rfc|max:150', as: 'email')]
    public string $email = '';

    #[Validate('required|string|min:3|max:200', as: 'objet')]
    public string $objet = '';

    #[Validate('required|string|min:10|max:3000', as: 'message')]
    public string $message = '';

    public string $website = '';

    public bool $submitted = false;

    public ?string $rateLimitError = null;

    public function submit(SendContactMessageAction $action): void
    {
        $this->rateLimitError = null;

        if ($this->website !== '') {
            abort(422);
        }

        $rateKey = 'contact:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $this->rateLimitError = "Trop d'envois récents. Merci de réessayer dans {$seconds} secondes.";

            return;
        }
        RateLimiter::hit($rateKey, 60);

        $validated = $this->validate();
        $action->execute($validated);

        $this->reset(['nom', 'telephone', 'email', 'objet', 'message', 'website']);
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
