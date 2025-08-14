<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Vacuno
            ['name' => 'Asado de Tira', 'category' => 'vacuno', 'default_price' => 8500, 'unit' => 'kg'],
            ['name' => 'Bife Chorizo', 'category' => 'vacuno', 'default_price' => 12000, 'unit' => 'kg'],
            ['name' => 'Entraña', 'category' => 'vacuno', 'default_price' => 9500, 'unit' => 'kg'],
            ['name' => 'Matambre', 'category' => 'vacuno', 'default_price' => 7500, 'unit' => 'kg'],
            ['name' => 'Vacío', 'category' => 'vacuno', 'default_price' => 10000, 'unit' => 'kg'],
            
            // Cerdo
            ['name' => 'Chuleta de Cerdo', 'category' => 'cerdo', 'default_price' => 6500, 'unit' => 'kg'],
            ['name' => 'Costillar de Cerdo', 'category' => 'cerdo', 'default_price' => 5500, 'unit' => 'kg'],
            ['name' => 'Longaniza', 'category' => 'cerdo', 'default_price' => 4500, 'unit' => 'kg'],
            ['name' => 'Chorizo', 'category' => 'cerdo', 'default_price' => 5000, 'unit' => 'kg'],
            
            // Pollo
            ['name' => 'Pollo Entero', 'category' => 'pollo', 'default_price' => 3500, 'unit' => 'kg'],
            ['name' => 'Pechuga de Pollo', 'category' => 'pollo', 'default_price' => 4500, 'unit' => 'kg'],
            ['name' => 'Muslo de Pollo', 'category' => 'pollo', 'default_price' => 3000, 'unit' => 'kg'],
            ['name' => 'Alitas de Pollo', 'category' => 'pollo', 'default_price' => 2500, 'unit' => 'kg'],
            
            // Mariscos
            ['name' => 'Camarones', 'category' => 'mariscos', 'default_price' => 15000, 'unit' => 'kg'],
            ['name' => 'Choritos', 'category' => 'mariscos', 'default_price' => 3500, 'unit' => 'kg'],
            ['name' => 'Reineta', 'category' => 'mariscos', 'default_price' => 8000, 'unit' => 'kg'],
            ['name' => 'Salmón', 'category' => 'mariscos', 'default_price' => 12000, 'unit' => 'kg'],
            
            // Verduras
            ['name' => 'Papas', 'category' => 'verduras', 'default_price' => 800, 'unit' => 'kg'],
            ['name' => 'Choclo', 'category' => 'verduras', 'default_price' => 300, 'unit' => 'unidad'],
            ['name' => 'Pimentón Rojo', 'category' => 'verduras', 'default_price' => 2000, 'unit' => 'kg'],
            ['name' => 'Cebolla', 'category' => 'verduras', 'default_price' => 700, 'unit' => 'kg'],
            ['name' => 'Zapallo Italiano', 'category' => 'verduras', 'default_price' => 1200, 'unit' => 'kg'],
            ['name' => 'Champiñones', 'category' => 'verduras', 'default_price' => 2500, 'unit' => 'kg'],
        ];
        
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
