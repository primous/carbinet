<?php

namespace App\Http\Requests;

use App\Support\DiagnosticQuestions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDiagnosticRequest extends FormRequest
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
            'profil' => ['required', Rule::in(DiagnosticQuestions::values(1))],
            'comptabilite_declarations' => ['required', Rule::in(DiagnosticQuestions::values(2))],
            'strategie_optimisation' => ['required', Rule::in(DiagnosticQuestions::values(3))],
            'objectif_prioritaire' => ['required', Rule::in(DiagnosticQuestions::values(4))],
            'nom_prospect' => ['required', 'string', 'min:2', 'max:150'],
            'telephone' => ['required', 'string', 'min:6', 'max:40'],
            'email' => ['nullable', 'email:rfc', 'max:150'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nom_prospect.required' => 'Veuillez indiquer votre nom complet.',
            'telephone.required' => 'Veuillez renseigner votre numéro de téléphone ou WhatsApp.',
            'email.email' => 'L\'adresse email saisie semble invalide.',
            'website.max' => 'Requête rejetée.',
        ];
    }
}
