<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|stringmin:3|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:pending, in_progress, done',
            'priority' => 'required|in:low, medium, high',
            'date' => 'required'
        ];
    }

    public function messages(): array {
        return [
            'name.required' => "El nombre de la tarea es obligatorio",
            'name.string' => "El nombre de la tarea tiene que se una cadena de texto",
            'name.min' => "El nombre debe tener como mínimo 3 letras",
            'name.max' => "Máximo de letras superado en el nombre",
            'status.required' => "El estado de la tarea es obligatorio",
            'status.in' => 'El estado solo puede ser "pending", "in_progress" o "done"',
            'priority.required' => "La prioridad de la tarea es obligatoria",
            'priority.in' => 'La prioridad de la tarea solo puede ser "pending", "in_progress" o "done"',
            'due_date.required' => 'La fecha aquí es obligatoria.',
        ];
    }
}
