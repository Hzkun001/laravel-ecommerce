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
        $cat1 = Category::firstOrCreate([
            'name' => 'Pakaian',
            'slug' => Str::slug('Pakaian'),
        ]);

        $cat2 = Category::firstOrCreate([
            'name' => 'Sepatu',
            'slug' => Str::slug('Sepatu'),
        ]);

        Product::firstOrCreate([
            'name' => 'Kemeja Flannel Pria',
        ], [
            'category_id' => $cat1->id,
            'slug' => Str::slug('Kemeja Flannel Pria'),
            'price' => 150000,
            'stock' => 50,
            'description' => 'Kemeja Flannel Pria yang cocok untuk acara kasual maupun semi-formal.',
            'image' => null,
        ]);

        Product::firstOrCreate([
            'name' => 'Sepatu Sneakers Putih',
        ], [
            'category_id' => $cat2->id,
            'slug' => Str::slug('Sepatu Sneakers Putih'),
            'price' => 350000,
            'stock' => 20,
            'description' => 'Sepatu Sneakers Putih untuk gaya kekinian dan nyaman.',
            'image' => null,
        ]);
    }
}
