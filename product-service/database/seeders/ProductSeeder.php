<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = database_path('seeders/products.json');

        if (!file_exists($filePath)) {
            throw new RuntimeException('Products JSON file not found: ' . $filePath);
        }

        $products = json_decode(
            file_get_contents($filePath),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!is_array($products)) {
            throw new RuntimeException('Invalid products JSON format.');
        }

        $now = now();

        $products = array_map(function ($product) use ($now) {
            return [
                'name'         => $product['name'],
                'price'        => $product['price'],
                'image'        => $product['image'],
                'description'  => $product['description'],
                'manufacturer' => $product['manufacturer'],
                'created_at'   => $now,
                'updated_at'   => $now,
            ];
        }, $products);

        // Insert in chunks to avoid oversized database queries.
        foreach (array_chunk($products, 100) as $chunk) {
            DB::table('products')->insert($chunk);
        }

        $this->command->info(count($products) . ' products seeded successfully!');
    }
}