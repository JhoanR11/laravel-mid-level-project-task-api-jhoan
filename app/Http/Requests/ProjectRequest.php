<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; /*por ahora */
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|stringmin:3|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:active, inactive'
        ];
    }

    public function messages(): array {
        return [
            'name.required' => "El nombre del proyecto es obligatorio",
            'name.string' => "El nombre del proyecto tiene que se una cadena de texto",
            'name.min' => "El nombre debe tener como mínimo 3 letras",
            'name.max' => "Máximo de letras superado en el nombre",
            'name.unique' => "El nombre del proyecto debe ser unico",
            'status.required' => "El estado del proyecto es obligatorio",
            'status.in' => 'El estado solo puede ser "active" o "inactive"',
        ];
    }
}
