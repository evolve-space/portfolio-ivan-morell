<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class JuguetesSeeder extends Seeder
{
    public function run(): void
    {
        Producto::insert([
            [
                'nombre' => 'Chuckit! Ultra Squeaker Ball',
                'descripcion' => 'Pelota para perros compatible con lanzador, disponible en diversos tamaños, colores y packs.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/61vHf0MFv7L._AC_SL1500_.jpg',
                'precio_rango' => '5.50 - 8.99€',
                'enlace_afiliado' => 'https://amzn.to/3E2Sdi9',
                'categoria' => 'juguetes',
            ],
            [
                'nombre' => 'SHARLOVY Juguetes XL',
                'descripcion' => 'Pack de 14 juguetes resistentes para masticadores agresivos de razas grandes. Incluye unidades sueltas e indestructibles.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/813Y5NjvWlL._AC_UL320_.jpg',
                'precio_rango' => '15.99 - 25.99€',
                'enlace_afiliado' => 'https://amzn.to/3RFpgvA',
                'categoria' => 'juguetes',
            ],
            [
                'nombre' => 'WinTour Juguetes con Sonido',
                'descripcion' => 'Juguetes indestructibles para masticadores agresivos. Con sonido de pavo, ideales para perros medianos y grandes.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71rUGbWgl5L._AC_SL1500_.jpg',
                'precio_rango' => '14.99 - 15.99€',
                'enlace_afiliado' => 'https://amzn.to/3Ea8927',
                'categoria' => 'juguetes',
            ],
            [
                'nombre' => 'atopo Juguete Hueso Goma',
                'descripcion' => 'Juguete de goma resistente de 13 pulgadas con forma de hueso y superficie convexa. Para perros de todos los tamaños.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71MVjd+yZfL._AC_SL1500_.jpg',
                'precio_rango' => '18.99 - 19.99€',
                'enlace_afiliado' => 'https://amzn.to/4jl8Q7r',
                'categoria' => 'juguetes',
            ],
            [
                'nombre' => 'Vesaneae Cuerdas Zanahoria',
                'descripcion' => 'Pack de 2 juguetes masticables en forma de zanahoria, hechos de cuerda trenzada para limpieza dental.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/710EG3qqAiL._AC_SL1500_.jpg',
                'precio_rango' => '8.99 - 9.99€',
                'enlace_afiliado' => 'https://amzn.to/4cJGWQN',
                'categoria' => 'juguetes',
            ],
            [
                'nombre' => 'AMFUN Juguetes Dentición',
                'descripcion' => 'Pack de 9 juguetes chirriantes para cachorros en etapa de dentición, tamaño pequeño, diseño tierno.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/81RICD6ByfL._AC_SL1500_.jpg',
                'precio_rango' => '13.99 - 14.99€',
                'enlace_afiliado' => 'https://amzn.to/4jo4koN',
                'categoria' => 'juguetes',
            ],
            [
                'nombre' => 'RUXAN Juguetes Indestructibles',
                'descripcion' => 'Juguetes de caucho natural con sonido squeak, ideales para perros grandes y masticadores intensos.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/6122Z2oNOyL._AC_SL1500_.jpg',
                'precio_rango' => '12.99 - 13.99€',
                'enlace_afiliado' => 'https://amzn.to/4cqg7AA',
                'categoria' => 'juguetes',
            ],
        ]);
    }
}
