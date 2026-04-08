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
            [
                'name' => 'Laravel',
                'slug' => 'laravel',
                'description' => 'អត្ថបទអំពី Laravel Framework',
            ],
            [
                'name' => 'Blade Engine',
                'slug' => 'blade-engine',
                'description' => 'ការប្រើប្រាស់ Blade Template Engine',
            ],
            [
                'name' => 'Tailwind CSS',
                'slug' => 'tailwind-css',
                'description' => 'Utility-First CSS Framework',
            ],
            [
                'name' => 'Livewire',
                'slug' => 'livewire',
                'description' => 'Full-stack framework សម្រាប់ Laravel',
            ],
            [
                'name' => 'Flux UI',
                'slug' => 'flux-ui',
                'description' => 'UI Components សម្រាប់ Livewire',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
