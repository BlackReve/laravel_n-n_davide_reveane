<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user' => 'required|min:2',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ];
    }

    public function messages(): array
    {
        return [
            'user.required' => 'Il nome è obbligatorio',
            'user.min' => 'Il nome deve avere almeno 2 caratteri',
            'email.required' => 'La mail è obbligatoria',
            'email.email' => 'Inserisci una mail valida',
            'message.required' => 'Il messaggio è obbligatorio',
            'message.min' => 'Il messaggio deve avere almeno 10 caratteri',
        ];
    }
}
