<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $table = 'pacientes';
    protected $primaryKey = 'id_paciente';
    protected $fillable = ['nombres', 'apellidos', 'ci', 'fecha_nacimiento', 'sexo', 'telefono', 'correo', 'direccion', 'fecha_registro', 'estado'];

    public function citas()
    {
        return $this->hasMany(Cita::class, 'id_paciente', 'id_paciente');
    }

    public function historiales()
    {
        return $this->hasMany(Historial::class, 'id_paciente', 'id_paciente');
    }

    public function facturas()
    {
        return $this->hasMany(Factura::class, 'id_paciente', 'id_paciente');
    }
}
