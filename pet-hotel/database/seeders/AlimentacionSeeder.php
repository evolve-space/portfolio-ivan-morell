<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class AlimentacionSeeder extends Seeder
{
    public function run(): void
    {
        Producto::insert([
            [
                'nombre' => 'Eukanuba Adulto Razas Grandes',
                'descripcion' => 'Alimento seco para perros adultos de razas grandes con pollo, formato de 3kg o 15kg.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/815Ztgs8iYL._AC_SL1500_.jpg',
                'precio_rango' => '19.99 - 35.99€',
                'enlace_afiliado' => 'https://amzn.to/42lHwzk',
                'categoria' => 'alimentacion',
            ],
            [
                'nombre' => 'MjAMjAM Aceite de Salmón',
                'descripcion' => 'Complemento alimenticio natural para perros y gatos, sin conservantes sintéticos, 500g.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/61h5oEFN6ML._AC_SL1500_.jpg',
                'precio_rango' => '16.99 - 17.99€',
                'enlace_afiliado' => 'https://amzn.to/3R6OYZP',
                'categoria' => 'alimentacion',
            ],
            [
                'nombre' => 'Pedigree Dentastix Snack Dental',
                'descripcion' => 'Snack dental para la higiene oral de perros medianos, pack de 56 unidades. Descuento disponible por compras recurrentes.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71-D4PDRKcL._AC_SL1500_.jpg',
                'precio_rango' => '21.99€',
                'enlace_afiliado' => 'https://amzn.to/3XT8Bs7',
                'categoria' => 'alimentacion',
            ],
            [
                'nombre' => 'Ultima Pequeño Adulto Buey',
                'descripcion' => 'Comida seca para perros pequeños adultos, sabor buey, 3kg. Disponible en varios sabores.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71OSRPJ5QKS._AC_SL1500_.jpg',
                'precio_rango' => '14.99€',
                'enlace_afiliado' => 'https://amzn.to/3XQyGYS',
                'categoria' => 'alimentacion',
            ],
            [
                'nombre' => 'Royal Canin Mini Adult',
                'descripcion' => 'Pienso para perros adultos de razas mini, disponible en 4kg o 2kg.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/51Ro8SkLgNL._AC_SL1000_.jpg',
                'precio_rango' => '16.99 - 29.00€',
                'enlace_afiliado' => 'https://amzn.to/42lU9tU',
                'categoria' => 'alimentacion',
            ],
            [
                'nombre' => 'MjAMjAM Comida Húmeda Premium',
                'descripcion' => 'Pack mixto con pollo, pato, ternera, pavo y cordero. Natural, con extra de carne, formatos de 6 x 200g - 800g.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71o4y5Cz29L._AC_SL1500_.jpg',
                'precio_rango' => '11.99 - 29.99€',
                'enlace_afiliado' => 'https://amzn.to/4llYwhi',
                'categoria' => 'alimentacion',
            ],
            [
                'nombre' => 'Nature\'s Variety No Grain Salmón',
                'descripcion' => 'Pienso sin cereales para perros adultos mini con salmón noruego, saco de 7kg.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/815ylfI63sL._AC_SL1500_.jpg',
                'precio_rango' => '49.99€',
                'enlace_afiliado' => 'https://amzn.to/3RBYZ1d',
                'categoria' => 'alimentacion',
            ],
            [
                'nombre' => 'Ultima Fit & Delicious Mini',
                'descripcion' => 'Paté en tarrina para perros mini, sabores pollo, vacuno y salmón. Caja 22x150g.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/81EfNT33liL._AC_SL1500_.jpg',
                'precio_rango' => '21.99 - 26.99€',
                'enlace_afiliado' => 'https://amzn.to/4jmtHaE',
                'categoria' => 'alimentacion',
            ],
            [
                'nombre' => 'Advance Medium Adult Pollo',
                'descripcion' => 'Pienso para perros adultos de razas medianas con pollo. Formato de 3kg o 14kg.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71oWZ0VQ5QL._AC_SL1500_.jpg',
                'precio_rango' => '15.99 - 55.09€',
                'enlace_afiliado' => 'https://amzn.to/3Ecc52o',
                'categoria' => 'alimentacion',
            ],
            [
                'nombre' => 'Avantis Pet Original',
                'descripcion' => 'Pienso para perros adultos de razas medianas y grandes, con pollo y arroz, 3kg o 15kg.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/51wnslWXRyL._AC_SL1200_.jpg',
                'precio_rango' => '6.99 - 25.50€',
                'enlace_afiliado' => 'https://amzn.to/4ci8bBq',
                'categoria' => 'alimentacion',
            ],
            [
                'nombre' => 'Arquivet Original Adult',
                'descripcion' => 'Pienso para perros adultos con pollo y arroz, formato 12kg.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71EPAyj57yL._AC_SL1500_.jpg',
                'precio_rango' => '25.99 - 27.99€',
                'enlace_afiliado' => 'https://amzn.to/4i6lI0m',
                'categoria' => 'alimentacion',
            ],
        ]);
    }
}

