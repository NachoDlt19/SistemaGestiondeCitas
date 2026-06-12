<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    use HasFactory;

    protected $table = 'recetas';
    protected $primaryKey = 'id_receta';
    protected $fillable = ['id_historial', 'medicamentos', 'indicaciones', 'fecha'];

    public function historial()
    {
        return $this->belongsTo(Historial::class, 'id_historial', 'id_historial');
    }
}
