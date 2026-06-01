<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class CamasSeeder extends Seeder
{
    public function run(): void
    {
        Producto::insert([
            [
                'nombre' => 'EHEYCIGA Cama Para Perros',
                'descripcion' => 'Cama para Perros Pequeños / Medianos / Grandes / Extra Grandes Impermeable con Espuma Viscoelástica, Lavable Sofá Perro Desmontable para Jaula en muchos colores',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71nI27bJy0L._AC_SL1500_.jpg',
                'precio_rango' => '54,99 - 129.99€',
                'enlace_afiliado' => 'https://amzn.to/42nqTmT',
                'categoria' => 'camas',
            ],
            [
                'nombre' => 'BREVANZA Cama Perro Cómoda y Cálida',
                'descripcion' => 'Felpa Camas para Perros Invierno, Cojin Redonda Perro Antideslizante, Cojines Suave Lavable, para Gatos y Perros Medianos Pequeños',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71QF1p4oZTL._AC_SL1500_.jpg',
                'precio_rango' => '13.49 - 16.99€',
                'enlace_afiliado' => 'https://amzn.to/4cqG1Vd',
                'categoria' => 'camas',
            ],
            [
                'nombre' => 'KSIIA Cama para Perros',
                'descripcion' => 'Camas Antiestres para Perros Grandes / Medianos / Pequeños, Colchon Cojín, Colchoneta Perro Lavable a Máquina, Fondo Antideslizante Dog Bed, disponible en Varios Colores',
                'imagen_url' => 'https://m.media-amazon.com/images/I/61azGm7BWUL._AC_SL1500_.jpg',
                'precio_rango' => '16.14 - 33.99€',
                'enlace_afiliado' => 'https://amzn.to/4i6ZOdw',
                'categoria' => 'camas',
            ],
            [
                'nombre' => 'EHEYCIGA Cama Perros Extra Grandes',
                'descripcion' => 'Cama para Perros Medianos / Grandes / Extra Grandes Impermeable con Espuma Viscoelástica, Lavable Sofá Perro Desmontable para Jaula en muchos colores',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71HqONExnKL._AC_SL1500_.jpg',
                'precio_rango' => '25.99 - 40.99€',
                'enlace_afiliado' => 'https://amzn.to/4246mov',
                'categoria' => 'camas',
            ],
        ]);
    }
}
