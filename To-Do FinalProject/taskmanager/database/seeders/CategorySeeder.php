<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Work',     'color' => '#3b82f6'], // blue
            ['name' => 'Personal', 'color' => '#8b5cf6'], // purple
            ['name' => 'Study',    'color' => '#f59e0b'], // amber
            ['name' => 'Health',   'color' => '#10b981'], // green
            ['name' => 'Shopping', 'color' => '#ec4899'], // pink
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
