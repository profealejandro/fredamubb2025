<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resultado extends Model
{
    use HasFactory;

    protected $table = 'resultados';

    protected $fillable = [
        'formulario_id',
        'cod_documento',
        'user_id',
        'user_email',
        'puntaje',
        'min',
        'max',
    ];

    /* =========================
       Relaciones
    ========================= */

    public function formulario()
    {
        return $this->belongsTo(Formulario::class);
    }

    public function evaluador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
