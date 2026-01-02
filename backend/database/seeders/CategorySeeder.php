<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Кухлі',
                'description' => 'Різноманітні кухлі для кави та чаю',
            ],
            [
                'name' => 'Термокухлі',
                'description' => 'Термокухлі для збереження температури напою',
            ],
            [
                'name' => 'Набори',
                'description' => 'Подарункові набори кухлів',
            ],
            [
                'name' => 'Дитячі кухлі',
                'description' => 'Кухлі для дітей з яскравими дизайнами',
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
            ]);
        }

        $this->command->info('Categories seeded successfully!');
    }
}
