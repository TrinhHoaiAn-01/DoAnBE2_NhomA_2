<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        foreach ([
            ['name' => 'Thuc pham', 'icon' => 'fa-apple-whole', 'sort_order' => 1],
            ['name' => 'Do uong', 'icon' => 'fa-bottle-water', 'sort_order' => 2],
            ['name' => 'My pham', 'icon' => 'fa-spray-can-sparkles', 'sort_order' => 3],
            ['name' => 'Gia dung', 'icon' => 'fa-blender', 'sort_order' => 4],
        ] as $category) {
            Category::query()->updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($category['name'])],
                $category + ['is_active' => true]
            );
        }
    }
}
