<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Electronics', 'Clothing', 'Books', 'Home & Garden', 'Toys'];

        foreach ($categories as $categoryName) {
            Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
                'is_active' => true,
            ]);
        }

        $categories = Category::all();

        for ($i = 0; $i < 20; $i++) {
            $name = fake()->unique()->words(3, true);
            Product::create([
                'category_id' => $categories->random()->id,
                'name' => ucfirst($name),
                'slug' => Str::slug($name),
                'description' => fake()->sentences(3, true),
                'price' => fake()->numberBetween(1000, 10000),
                'stock_quantity' => fake()->numberBetween(0, 50),
                'is_active' => true,
            ]);
        }
    }
}
