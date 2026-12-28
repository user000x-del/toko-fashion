<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Kaos' => [
                ['Kaos Polos Basic', 75000],
                ['Kaos Oversize Street', 120000],
            ],
            'Kemeja' => [
                ['Kemeja Flanel Kotak', 185000],
                ['Kemeja Linen Santai', 210000],
            ],
            'Celana' => [
                ['Celana Chino Slim', 190000],
                ['Celana Jeans Regular', 250000],
            ],
        ];
        foreach ($data as $categoryName => $products) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName]
            );

            foreach ($products as [$name, $price]) {
                $product = Product::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'description' => $name . ' dengan bahan nyaman untuk dipakai sehari-hari.',
                        'price' => $price,
                    ]
                );

                foreach (['S', 'M', 'L', 'XL'] as $size) {
                    foreach (['Hitam', 'Putih'] as $color) {
                        $product->variants()->firstOrCreate(
                            ['size' => $size, 'color' => $color],
                            ['stock' => rand(0, 20)]
                        );
                    }
                }
            }
        }
    }
}
