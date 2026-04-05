<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Work', 'color' => '#ff0000'],
            ['name' => 'Personal', 'color' => '#00ff00'],
            ['name' => 'Urgent', 'color' => '#0000ff'],
            ['name' => 'Shopping', 'color' => '#ffff00'],
            ['name' => 'Health', 'color' => '#ff00ff'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
