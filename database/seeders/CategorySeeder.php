<?php

namespace Database\Seeders;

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
            [
                'name' => 'Entertainment',
                'icon' => '🎬',
                'color' => '#ff6b9d',
            ],
            [
                'name' => 'Software/SaaS',
                'icon' => '💻',
                'color' => '#4a90e2',
            ],
            [
                'name' => 'Cloud Services',
                'icon' => '☁️',
                'color' => '#9b59b6',
            ],
            [
                'name' => 'Marketing Tools',
                'icon' => '📊',
                'color' => '#f39c12',
            ],
            [
                'name' => 'Education',
                'icon' => '📚',
                'color' => '#50c878',
            ],
            [
                'name' => 'Health & Fitness',
                'icon' => '💪',
                'color' => '#e74c3c',
            ],
            [
                'name' => 'Other',
                'icon' => '📦',
                'color' => '#95a5a6',
            ],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
