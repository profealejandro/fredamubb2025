<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormularioCriterio extends Model
{
    protected $table = 'formulario_criterio';

    protected $fillable = [
        'formulario_id',
        'criterio_id',
    ];
}
