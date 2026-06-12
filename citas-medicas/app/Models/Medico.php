<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    use HasFactory;

    protected $table = 'medicos';
    protected $primaryKey = 'id_medico';
    protected $fillable = ['nombres', 'apellidos', 'especialidad', 'telefono', 'correo', 'direccion', 'fecha_registro', 'estado'];

    public function citas()
    {
        return $this->hasMany(Cita::class, 'id_medico', 'id_medico');
    }
}
