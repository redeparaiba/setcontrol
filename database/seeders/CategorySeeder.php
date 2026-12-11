<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Câmeras', 'icon' => 'fas fa-video', 'color' => '#3498db'],
            ['name' => 'Tripés', 'icon' => 'fas fa-object-group', 'color' => '#9b59b6'],
            ['name' => 'Iluminação', 'icon' => 'fas fa-lightbulb', 'color' => '#f1c40f'],
            ['name' => 'Áudio', 'icon' => 'fas fa-microphone', 'color' => '#e74c3c'],
            ['name' => 'Baterias', 'icon' => 'fas fa-battery-full', 'color' => '#27ae60'],
            ['name' => 'Acessórios', 'icon' => 'fas fa-puzzle-piece', 'color' => '#95a5a6'],
            ['name' => 'Transmissão', 'icon' => 'fas fa-broadcast-tower', 'color' => '#e67e22'],
            ['name' => 'Mochilas', 'icon' => 'fas fa-briefcase', 'color' => '#1abc9c'],
        ];

        foreach ($categories as $index => $category) {
            DB::table('categories')->insert([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'icon' => $category['icon'],
                'color' => $category['color'],
                'sort_order' => $index + 1,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
