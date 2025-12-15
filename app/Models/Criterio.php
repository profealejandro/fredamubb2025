<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterio extends Model
{
    protected $fillable = [
        'nombre',
        'importancia',
        'ponderacion',
        'descripcion',
    ];

    // =========================
    // Relaciones
    // =========================

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class);
    }

    public function principales()
    {
        return $this->hasMany(Pregunta::class)
                    ->where('tipo', 'principal');
    }

    public function subpreguntas()
    {
        return $this->hasMany(Pregunta::class)
                    ->where('tipo', 'subpregunta');
    }

    public function formularios()
    {
        return $this->belongsToMany(
            Formulario::class,
            'formulario_criterio'
        )->withTimestamps();
    }
}
