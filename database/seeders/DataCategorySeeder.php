<?php

namespace Database\Seeders;

use App\Models\DataCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DataCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'  => 'Kimlik & Finans',
                'slug'  => 'kimlik-finans',
                'color' => '#f59e0b', // Amber
                'icon'  => '🪪',
            ],
            [
                'name'  => 'Cihaz & Ağ',
                'slug'  => 'cihaz-ag',
                'color' => '#3b82f6', // Blue
                'icon'  => '📱',
            ],
            [
                'name'  => 'Davranışsal',
                'slug'  => 'davranissal',
                'color' => '#8b5cf6', // Purple
                'icon'  => '🧠',
            ],
            [
                'name'  => 'Konum',
                'slug'  => 'konum',
                'color' => '#10b981', // Green
                'icon'  => '📍',
            ],
        ];

        foreach ($categories as $category) {
            DataCategory::firstOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
