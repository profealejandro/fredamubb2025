<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipalidad extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
    ];

    public function formularios()
    {
        return $this->hasMany(Formulario::class);
    }
}
