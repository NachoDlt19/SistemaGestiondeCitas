<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecetaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_historial' => 'required|exists:historiales,id_historial',
            'medicamentos' => 'required|string|max:1000',
            'indicaciones' => 'required|string|max:1000',
            'fecha' => 'required|date',
        ];
    }
}
