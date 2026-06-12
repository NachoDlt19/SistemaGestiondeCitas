<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class MedicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $medicoId = $this->route('medico')?->id_medico ?? null;
        $userId = optional(User::where('medico_id', $medicoId)->first())->id;

        return [
            'nombres' => 'required|string|max:120',
            'apellidos' => 'required|string|max:120',
            'especialidad' => 'required|string|max:120',
            'telefono' => 'nullable|string|max:50',
            'correo' => 'required|email|max:150|unique:medicos,correo,' . $medicoId . ',id_medico|unique:users,email,' . $userId,
            'direccion' => 'nullable|string|max:1000',
            'fecha_registro' => 'nullable|date',
            'estado' => 'required|in:Activo,Inactivo',
            'password' => ($this->isMethod('post') ? 'required' : 'nullable') . '|string|min:6|confirmed',
        ];
    }
}
