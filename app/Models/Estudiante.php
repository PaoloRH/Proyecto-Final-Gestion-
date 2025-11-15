<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estudiante extends Model
{
    use SoftDeletes;
    
    protected $guarded = [];

    // Relación: un estudiante tiene muchos comentarios
    public function comentarios() {
        return $this->hasMany(Comentario::class);
    }

    // Relación: un estudiante tiene muchas notas
    public function notas()
    {
        return $this->hasMany(Nota::class);
    }
}
