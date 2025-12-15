<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pregunta extends Model
{
    use HasFactory;

    protected $fillable = [
        'criterio_id',
        'parent_id',
        'tipo',          // principal | subpregunta
        'enunciado',
        'opciones',      // JSON: opciones + puntajes
        'orden',
    ];

    protected $casts = [
        'opciones' => 'array', // MUY IMPORTANTE
    ];

    // =====================
    // Relaciones
    // =====================

    // Pregunta pertenece a un criterio
    public function criterio()
    {
        return $this->belongsTo(Criterio::class);
    }

    // Subpreguntas de una pregunta principal
    public function subpreguntas()
    {
        return $this->hasMany(Pregunta::class, 'parent_id');
    }

    // Pregunta principal (si esta es subpregunta)
    public function principal()
    {
        return $this->belongsTo(Pregunta::class, 'parent_id');
    }

    // Formularios (si decides mantener esta relación)
    public function formularios()
    {
        return $this->belongsToMany(Formulario::class);
    }
}
