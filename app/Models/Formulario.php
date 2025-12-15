<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formulario extends Model
{
    use HasFactory;

    protected $table = 'formularios';

    protected $fillable = [
        'municipalidad_id',
    ];

    // =========================
    // Relaciones
    // =========================

    public function municipalidad()
    {
        return $this->belongsTo(Municipalidad::class, 'municipalidad_id');
    }

    // 🔑 NUEVA relación correcta
    public function criterios()
    {
        return $this->belongsToMany(
            Criterio::class,
            'formulario_criterio'
        )->withTimestamps();
    }

    // Resultados de evaluación
    public function resultados()
    {
        return $this->hasMany(Resultado::class);
    }
}
