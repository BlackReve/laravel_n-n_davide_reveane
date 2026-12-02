<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TagRequest extends FormRequest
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
            'name' => 'required|min:2|max:30|unique:tags,name',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Il nome del tag è obbligatorio',
            'name.min' => 'Il nome del tag deve avere almeno 2 caratteri',
            'name.max' => 'Il nome del tag può avere al massimo 30 caratteri',
            'name.unique' => 'Questo tag esiste già',
        ];
    }
}
