<?php

namespace App\Http\Controllers;

use App\Actions\RunDiagnosticAction;
use App\Http\Requests\StoreDiagnosticRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\RateLimiter;

class DiagnosticController extends Controller
{
    public function store(StoreDiagnosticRequest $request, RunDiagnosticAction $action): RedirectResponse
    {
        $rateKey = 'diagnostic:'.$request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            return back()->withErrors([
                'nom_prospect' => 'Trop de tentatives. Merci de patienter une minute.',
            ]);
        }
        RateLimiter::hit($rateKey, 60);

        $diagnostic = $action->execute($request->validated());

        return redirect()
            ->route('diagnostic')
            ->with('latest_diagnostic', [
                'id' => $diagnostic->id,
                'score' => $diagnostic->score,
                'risque' => $diagnostic->niveau_risque->label(),
                'nom' => $diagnostic->nom_prospect,
                'telephone' => $diagnostic->telephone,
                'email' => $diagnostic->email,
            ]);
    }
}
