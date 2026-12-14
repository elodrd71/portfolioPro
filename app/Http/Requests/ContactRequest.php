<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email:rfc', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['nullable', 'max:0'], // champ piège
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Merci d\'indiquer votre nom.',
            'email.required'   => 'Merci d\'indiquer votre email.',
            'email.email'      => 'Cet email ne semble pas valide.',
            'message.required' => 'Votre message est vide.',
            'message.min'      => 'Votre message est trop court (10 caractères minimum).',
        ];
    }
}