<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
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
            'title' => 'required|min:3',
            'studio' => 'required',
            'year' => 'required|numeric',
            'body' => 'required|min:5',
            // In modifica (PUT) l'immagine è facoltativa: se non caricata resta quella attuale
            'img' => $this->isMethod('post') ? 'required|image' : 'nullable|image',
            // I tag sono facoltativi, ma se presenti devono esistere nella tabella tags
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Il titolo è obbligatorio',
            'title.min' => 'Il titolo deve avere almeno 3 caratteri',
            'studio.required' => 'Il campo studio di animazione è obbligatorio',
            'year.required' => 'Il campo anno è obbligatorio',
            'year.numeric' => 'Il campo anno deve essere numerico',
            'body.required' => 'Il campo recensione è obbligatorio',
            'body.min' => 'La recensione deve avere almeno 5 caratteri',
            'img.required' => 'L\'immagine è obbligatoria',
            'img.image' => 'Il file deve essere di tipo immagine',
            'tags.*.exists' => 'Uno dei tag selezionati non esiste',
        ];
    }
}
