<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prediccion extends Model
{

    protected $table = 'prediccions';

    protected $fillable = [
        'imagen_base64',
        'raza_predecida',
        'es_correcta',
        'raza_real',
    ];
}
