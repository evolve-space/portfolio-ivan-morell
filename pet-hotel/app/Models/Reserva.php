<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Mascota;


class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mascota_id',
        'nombre_persona',
        'num_telefono',
        'nombre_animal',
        'raza_animal',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'precio',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function mascota()
    // {
    //     return $this->belongsTo(Mascota::class);
    // }

    public function mascotas() {
        return $this->belongsToMany(Mascota::class, 'mascota_reserva')->withTimestamps();
    }

}
