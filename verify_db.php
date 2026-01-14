<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;

echo "Checking tables...\n";
$tables = ['categories', 'products', 'orders', 'order_items'];
foreach ($tables as $table) {
    echo "$table: " . (Schema::hasTable($table) ? "EXISTS" : "MISSING") . "\n";
}

echo "\nChecking data...\n";
echo "Categories count: " . Category::count() . "\n";
echo "Products count: " . Product::count() . "\n";

if (Product::count() > 0) {
    $p = Product::first();
    echo "Sample Product: {$p->name} ({$p->price} cents)\n";
    echo "Product Category: " . ($p->category ? $p->category->name : 'None') . "\n";
}
