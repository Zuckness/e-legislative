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
                'name' => 'Ordinances',
                'description' => 'Local ordinances and regulations',
                'color' => '#007bff'
            ],
            [
                'name' => 'Resolutions',
                'description' => 'Sangguniang Bayan resolutions',
                'color' => '#28a745'
            ],
            [
                'name' => 'Budget Appropriations',
                'description' => 'Budget and financial appropriations',
                'color' => '#ffc107'
            ],
            [
                'name' => 'Personnel Matters',
                'description' => 'Personnel appointments and promotions',
                'color' => '#17a2b8'
            ],
            [
                'name' => 'Infrastructure Projects',
                'description' => 'Infrastructure and development projects',
                'color' => '#fd7e14'
            ],
            [
                'name' => 'Health and Sanitation',
                'description' => 'Health programs and sanitation measures',
                'color' => '#20c997'
            ],
            [
                'name' => 'Education',
                'description' => 'Educational programs and initiatives',
                'color' => '#6f42c1'
            ],
            [
                'name' => 'Agriculture',
                'description' => 'Agricultural programs and support',
                'color' => '#198754'
            ]
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
