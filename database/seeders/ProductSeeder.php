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
        Product::create([
            'name' => 'Smartphone',
            'category_id' => 1,
            'price' => 699.99,
            "sku" => "SPH-001",
            'stock' => 50,
            "description" => "A high-end smartphone with a sleek design and powerful features."
        ]);
    }
}
