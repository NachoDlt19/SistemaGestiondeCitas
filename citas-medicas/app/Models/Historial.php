<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historial extends Model
{
    use HasFactory;

    protected $table = 'historiales';
    protected $primaryKey = 'id_historial';
    protected $fillable = ['id_paciente', 'fecha', 'diagnostico', 'tratamiento', 'observaciones'];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente', 'id_paciente');
    }

    public function recetas()
    {
        return $this->hasMany(Receta::class, 'id_historial', 'id_historial');
    }
}
