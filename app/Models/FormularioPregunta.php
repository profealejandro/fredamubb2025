<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormularioPregunta extends Model
{
    use HasFactory;

    protected $table = 'formulario_pregunta'; // Nombre de la tabla

    protected $fillable = ['formulario_id', 'pregunta_id']; // Campos que se pueden asignar masivamente
}
