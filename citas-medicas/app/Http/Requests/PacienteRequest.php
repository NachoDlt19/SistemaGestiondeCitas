<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class PacienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pacienteId = $this->route('paciente')?->id_paciente ?? null;
        $userId = optional(User::where('paciente_id', $pacienteId)->first())->id;

        return [
            'nombres' => 'required|string|max:120',
            'apellidos' => 'required|string|max:120',
            'ci' => 'required|string|max:100|unique:pacientes,ci,' . $pacienteId . ',id_paciente',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|in:M,F,Otro',
            'telefono' => 'nullable|string|max:50',
            'correo' => 'required|email|max:150|unique:pacientes,correo,' . $pacienteId . ',id_paciente|unique:users,email,' . $userId,
            'direccion' => 'nullable|string|max:1000',
            'fecha_registro' => 'nullable|date',
            'estado' => 'required|in:Activo,Inactivo',
            'password' => ($this->isMethod('post') ? 'required' : 'nullable') . '|string|min:6|confirmed',
        ];
    }
}
