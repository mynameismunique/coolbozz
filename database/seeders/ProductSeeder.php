<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Coolbozz Hoodie Hitam',
            'slug' => 'coolbozz-hoodie-hitam',
            'description' => 'Hoodie premium dengan bahan cotton combed 30s. Desain eksklusif Coolbozz. Tersedia berbagai ukuran.',
            'price' => 299000,
            'stock' => 15,
            'sizes' => json_encode(['S', 'M', 'L', 'XL']),
            'colors' => json_encode(['Hitam']),
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Coolbozz T-Shirt Putih',
            'slug' => 'coolbozz-tshirt-putih',
            'description' => 'Kaos oblong dengan sablon depan dan belakang. Bahan adem dan nyaman.',
            'price' => 129000,
            'stock' => 30,
            'sizes' => json_encode(['M', 'L', 'XL', 'XXL']),
            'colors' => json_encode(['Putih']),
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Coolbozz Jaket Denim',
            'slug' => 'coolbozz-jaket-denim',
            'description' => 'Jaket denim dengan cutting modern. Cocok untuk gaya kasual.',
            'price' => 450000,
            'stock' => 10,
            'sizes' => json_encode(['M', 'L', 'XL']),
            'colors' => json_encode(['Biru Tua']),
            'is_active' => true,
        ]);
    }
}