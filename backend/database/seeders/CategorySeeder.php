<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pendidikan',
                'slug' => 'pendidikan',
                'description' => 'Program donasi untuk pendidikan',
                'color' => 'primary',
                'icon' => 'academic-cap',
            ],
            [
                'name' => 'Kesehatan',
                'slug' => 'kesehatan',
                'description' => 'Program donasi untuk kesehatan',
                'color' => 'danger',
                'icon' => 'heart',
            ],
            [
                'name' => 'Bencana Alam',
                'slug' => 'bencana-alam',
                'description' => 'Bantuan untuk korban bencana alam',
                'color' => 'warning',
                'icon' => 'exclamation-triangle',
            ],
            [
                'name' => 'Kemanusiaan',
                'slug' => 'kemanusiaan',
                'description' => 'Program kemanusiaan',
                'color' => 'success',
                'icon' => 'hand-raised',
            ],
            [
                'name' => 'Pembangunan',
                'slug' => 'pembangunan',
                'description' => 'Program pembangunan infrastruktur',
                'color' => 'info',
                'icon' => 'building-office',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
