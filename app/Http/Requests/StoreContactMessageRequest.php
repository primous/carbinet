<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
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
            'nom' => ['required', 'string', 'min:2', 'max:150'],
            'telephone' => ['required', 'string', 'min:6', 'max:40'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'objet' => ['required', 'string', 'min:3', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Votre nom est requis.',
            'telephone.required' => 'Votre numéro de téléphone est requis.',
            'email.required' => 'Votre adresse email est requise.',
            'objet.required' => 'L\'objet de votre demande est requis.',
            'message.min' => 'Merci de détailler votre message (10 caractères minimum).',
            'website.max' => 'Requête rejetée.',
        ];
    }
}
