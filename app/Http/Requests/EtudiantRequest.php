<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class EtudiantRequest extends FormRequest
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
            "nom"=>"required|string|max:10|min:3",
            "prenom"=>"required|string|max:10|min:3",
            "email"=>"required|email",
            "date_naissance"=>"date",
            "filiere_id"=>"required|numeric|exists:filieres,id"
        ];
    }
}
