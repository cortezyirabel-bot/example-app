<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'nombre' => 'Tecnología y Electrónica',
                'descripcion' => 'Dispositivos de última generación, gadgets y componentes electrónicos.'
            ],
            [
                'nombre' => 'Hogar y Decoración',
                'descripcion' => 'Muebles, iluminación y artículos para el confort de tu casa.'
            ],
            [
                'nombre' => 'Ropa y Moda',
                'descripcion' => 'Tendencias en vestuario, calzado y accesorios para todos.'
            ],
            [
                'nombre' => 'Salud y Bienestar',
                'descripcion' => 'Cuidado personal, suplementos y productos de parafarmacia.'
            ],
            [
                'nombre' => 'Deportes y Outdoor',
                'descripcion' => 'Equipamiento deportivo, ropa técnica y artículos para aire libre.'
            ],
            [
                'nombre' => 'Alimentos y Gourmet',
                'descripcion' => 'Selección de productos alimenticios de alta calidad y delicatessen.'
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['nombre' => $category['nombre']], $category);
        }
    }
}
