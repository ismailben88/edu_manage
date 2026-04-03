<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class NoteRequest extends FormRequest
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
            "etudiant_id"=>["required","exists:etudiants,id"],
            "matiere_id"=>["required","exists:matieres,id"],
            "note"=>["required","min:0","max:20"],
            "semestre"=>["required"]
        ];
    }
}
