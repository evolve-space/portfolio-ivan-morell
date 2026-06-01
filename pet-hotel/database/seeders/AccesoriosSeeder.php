<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class AccesoriosSeeder extends Seeder
{
    public function run(): void
    {
        Producto::insert([
            [
                'nombre' => 'Meadowlark Funda de Asiento',
                'descripcion' => 'Hamaca impermeable universal para mascotas. Protección completa para asiento trasero, puertas y reposacabezas. Tamaño estándar y XL.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71ccXTsr+YL._AC_UL320_.jpg',
                'precio_rango' => '69.99 - 79.99€',
                'enlace_afiliado' => 'https://amzn.to/3FYccyU',
                'categoria' => 'accesorios',
            ],
            [
                'nombre' => 'BYGD Asiento para Mascotas',
                'descripcion' => 'Cesta para coche con varilla de soporte, ideal para perros pequeños y medianos. Cómodo y seguro.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/81MMmgKUmRS._AC_SL1500_.jpg',
                'precio_rango' => '19.99€',
                'enlace_afiliado' => 'https://amzn.to/3RHAVtT',
                'categoria' => 'accesorios',
            ],
            [
                'nombre' => 'Comedero Automático para Gatos',
                'descripcion' => 'Dispensador con temporizador programable para 1 a 6 comidas al día, función de grabación de voz de 10s y 3L de capacidad. Disponible en varios colores.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71823ihrMEL._AC_SL1500_.jpg',
                'precio_rango' => '49.99€',
                'enlace_afiliado' => 'https://amzn.to/3G2PFBc',
                'categoria' => 'accesorios',
            ],
            [
                'nombre' => 'Comedero Elevado para Mascotas',
                'descripcion' => 'Cuenco elevado ideal para perros pequeños y gatos, con base de madera antideslizante. Saludable y práctico.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71btoH5ffdL._AC_SL1500_.jpg',
                'precio_rango' => '18.99€',
                'enlace_afiliado' => 'https://amzn.to/4cpAUo5',
                'categoria' => 'accesorios',
            ],
            [
                'nombre' => 'Vinabo Comedero Antivoracidad',
                'descripcion' => 'Comedero con diseño antivoracidad para alimentación saludable y digestión lenta. Apto para perros de todos los tamaños.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/61ixCPcNf7L._AC_SL1500_.jpg',
                'precio_rango' => '9.99€',
                'enlace_afiliado' => 'https://amzn.to/4ieMDav',
                'categoria' => 'accesorios',
            ],
            [
                'nombre' => 'Amazon Basics Bolsas para Perros',
                'descripcion' => 'Pack de 300 bolsas sin fragancia con dispensador y clip para correa. Contiene 20 paquetes de 15 bolsas.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/61AaxwRtBkL._AC_SL1500_.jpg',
                'precio_rango' => '9.99 - 11.99€',
                'enlace_afiliado' => 'https://amzn.to/4lmPErS',
                'categoria' => 'accesorios',
            ],
            [
                'nombre' => 'Pecute Comedero Acero Inoxidable',
                'descripcion' => 'Comedero de acero inoxidable con base antideslizante de silicona. Capacidad de 800ml e incluye pala de comida. Disponible en varios colores.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/617OzEz+TtL._AC_SL1500_.jpg',
                'precio_rango' => '16.99€',
                'enlace_afiliado' => 'https://amzn.to/4293sPk',
                'categoria' => 'accesorios',
            ],
            [
                'nombre' => 'Pecute Cepillo Quitapelo',
                'descripcion' => 'Cepillo para pelo corto y largo con perlas adhesivas para una muda cómoda. Varios colores y tamaños.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71-4CKjz+5L._AC_SL1500_.jpg',
                'precio_rango' => '10.99€',
                'enlace_afiliado' => 'https://amzn.to/3EfFQ28',
                'categoria' => 'accesorios',
            ],
        ]);
    }
}
