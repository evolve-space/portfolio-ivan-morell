<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class HigieneSeeder extends Seeder
{
    public function run(): void
    {
        Producto::insert([
            [
                'nombre' => 'Emotiset Perchero Organizador',
                'descripcion' => 'Organizador de madera personalizable con pizarra, ideal para correas y accesorios. Color blanco vintage.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/71C8PLjZvKL._AC_SL1492_.jpg',
                'precio_rango' => '31.99€',
                'enlace_afiliado' => 'https://amzn.to/3RvXMZD',
                'categoria' => 'higiene',
            ],
            [
                'nombre' => 'Earth Rated Toallitas Hipoalergénicas',
                'descripcion' => 'Toallitas para limpiar y eliminar olores de patas, cuerpo y trasero, sin aroma, también disponible con lavanda. 100 unidades.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/61P2BRuFA-L._AC_SL1500_.jpg',
                'precio_rango' => '9.99 - 10.99€',
                'enlace_afiliado' => 'https://amzn.to/4j7sww5',
                'categoria' => 'higiene',
            ],
            [
                'nombre' => 'Kit Higiene Bucal para Perros',
                'descripcion' => 'Incluye 2 pastas de dientes de 100g, cepillo triple y cepillo de dedo. Elimina sarro y mal aliento. Sabor menta.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/61s8D+WmttL._AC_SL1500_.jpg',
                'precio_rango' => '14.99€',
                'enlace_afiliado' => 'https://amzn.to/3EiTbH5',
                'categoria' => 'higiene',
            ],
            [
                'nombre' => 'MENFORSAN Pack Higiene y Belleza',
                'descripcion' => 'Incluye champú con acondicionador, colonia y champú en espuma. Aroma a fresa, ideal para perros y gatos.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/61TMQ5A9GPL._AC_SL1080_.jpg',
                'precio_rango' => '14.99 - 15.99€',
                'enlace_afiliado' => 'https://amzn.to/4jldDpy',
                'categoria' => 'higiene',
            ],
            [
                'nombre' => 'Artero Champú Hidratante',
                'descripcion' => 'Champú para perros de pelo largo o seco. Ideal para Yorkshire, Bichón Maltés, con biotina para hidratar profundamente.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/51Kf1DnTDIS._AC_SL1000_.jpg',
                'precio_rango' => '14.99€',
                'enlace_afiliado' => 'https://amzn.to/3Ymo1W0',
                'categoria' => 'higiene',
            ],
            [
                'nombre' => 'iQ Pet Care Pack Champú + Acondicionador',
                'descripcion' => 'Pack de champú neutro y acondicionador desenredante para todo tipo de pelo y raza. Incluye dispensador de bolsas. 600 ml.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/61CI3BaYeOL._AC_SL1080_.jpg',
                'precio_rango' => '8.99€',
                'enlace_afiliado' => 'https://amzn.to/42GpMje',
                'categoria' => 'higiene',
            ],
            [
                'nombre' => 'Gimars Tijeras Peluquería Canina',
                'descripcion' => 'Set 6 en 1 de tijeras de acero inoxidable con punta redonda de seguridad. Varios colores y combinaciones disponibles.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/81conbsOsuL._AC_SL1500_.jpg',
                'precio_rango' => '17.99 - 24.99€',
                'enlace_afiliado' => 'https://amzn.to/4lrwkJZ',
                'categoria' => 'higiene',
            ],
            [
                'nombre' => 'Candure Cortauñas Profesional',
                'descripcion' => 'Cortauñas con protector de seguridad para perros, gatos y conejos. Fabricado en acero inoxidable.',
                'imagen_url' => 'https://m.media-amazon.com/images/I/618K0JtmZFL._AC_SL1500_.jpg',
                'precio_rango' => '6.99€',
                'enlace_afiliado' => 'https://amzn.to/44h0FEW',
                'categoria' => 'higiene',
            ],
        ]);
    }
}
