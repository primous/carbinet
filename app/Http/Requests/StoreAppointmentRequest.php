<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nom_complet' => ['required', 'string', 'min:2', 'max:150'],
            'telephone' => ['required', 'string', 'min:6', 'max:40'],
            'email' => ['nullable', 'email:rfc', 'max:150'],
            'pilier_ou_service' => ['required', 'string', 'max:160'],
            'diagnostic_id' => ['nullable', 'integer', 'exists:diagnostics,id'],
            'date_souhaitee' => ['required', 'date', 'after_or_equal:today'],
            'creneau' => ['required', Rule::in(['08h30 - 10h30', '11h00 - 13h00', '14h30 - 16h30', '16h30 - 18h00'])],
            'message' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nom_complet.required' => 'Votre nom complet est requis.',
            'telephone.required' => 'Votre numéro de téléphone ou WhatsApp est requis.',
            'date_souhaitee.after_or_equal' => 'La date souhaitée doit être aujourd\'hui ou ultérieure.',
            'website.max' => 'Requête rejetée.',
        ];
    }
}
