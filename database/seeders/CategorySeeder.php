<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Electronics',
            'Fashion & Clothing',
            'Home & Living',
            'Food & Groceries',
            'Beauty & Health',
            'Sports & Outdoors',
            'Automotive',
            'Services',
            'Digital Products',
            'Other',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category]);
        }
    }
}
