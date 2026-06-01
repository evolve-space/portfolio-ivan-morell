<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mascota extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nombre',
        'raza',
        'tamano',
        'edad',
        'observaciones',
        'imagen',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
    public function reservas()
    {
        return $this->belongsToMany(Reserva::class, 'mascota_reserva')->withTimestamps();
    }
}
