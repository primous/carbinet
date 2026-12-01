<?php

namespace App\Http\Controllers;

use App\Actions\SendContactMessageAction;
use App\Http\Requests\StoreContactMessageRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    public function store(StoreContactMessageRequest $request, SendContactMessageAction $action): RedirectResponse
    {
        $rateKey = 'contact:'.$request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            return back()->withInput()->withErrors([
                'nom' => 'Trop de messages envoyés. Merci de patienter une minute.',
            ]);
        }
        RateLimiter::hit($rateKey, 60);

        $action->execute($request->validated());

        return redirect()
            ->route('contact')
            ->with('contact_success', 'Votre message a bien été transmis au Cabinet IFS SARL.');
    }
}
