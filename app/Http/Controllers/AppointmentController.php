<?php

namespace App\Http\Controllers;

use App\Actions\BookAppointmentAction;
use App\Http\Requests\StoreAppointmentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\RateLimiter;

class AppointmentController extends Controller
{
    public function store(StoreAppointmentRequest $request, BookAppointmentAction $action): RedirectResponse
    {
        $rateKey = 'appointment:'.$request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            return back()->withInput()->withErrors([
                'nom_complet' => 'Trop de demandes envoyées. Merci de patienter une minute.',
            ]);
        }
        RateLimiter::hit($rateKey, 60);

        $action->execute($request->validated());

        return redirect()
            ->route('rendez-vous')
            ->with('appointment_success', 'Votre demande de consultation a bien été enregistrée.');
    }
}
