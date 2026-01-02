<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have categories first
        $categories = Category::all();

        if ($categories->isEmpty()) {
            $this->command->warn('Please run CategorySeeder first!');
            return;
        }

        $mugsCategory = $categories->where('slug', 'mugs')->first() ?? $categories->first();

        $products = [
            // Christmas Collection
            [
                'name' => 'Різдвяний кухоль з оленем',
                'description' => 'Святковий кухоль з новорічним дизайном оленів та зірок. Ідеальний подарунок на Різдво.',
                'price' => 299.99,
                'stock' => 25,
                'collection' => 'christmas',
                'availability' => 'in_stock',
                'is_featured' => true,
                'sales_count' => 45,
            ],
            [
                'name' => 'Кухоль "Санта Клаус"',
                'description' => 'Веселий Санта на червоному фоні. Створює святкову атмосферу.',
                'price' => 279.99,
                'stock' => 18,
                'collection' => 'christmas',
                'availability' => 'in_stock',
                'is_featured' => true,
                'sales_count' => 38,
            ],
            [
                'name' => 'Різдвяна ялинка кухоль',
                'description' => 'Елегантний дизайн з новорічною ялинкою та гірляндами.',
                'price' => 289.99,
                'stock' => 0,
                'collection' => 'christmas',
                'availability' => 'pre_order',
                'is_featured' => false,
                'sales_count' => 22,
            ],

            // Easter Collection
            [
                'name' => 'Великодній кухоль з писанками',
                'description' => 'Традиційні українські писанки на білому фоні. Символ весняного свята.',
                'price' => 259.99,
                'stock' => 30,
                'collection' => 'easter',
                'availability' => 'in_stock',
                'is_featured' => false,
                'sales_count' => 15,
            ],
            [
                'name' => 'Кухоль "Весняні квіти"',
                'description' => 'Ніжні весняні квіти та пасхальні яйця створюють святковий настрій.',
                'price' => 269.99,
                'stock' => 22,
                'collection' => 'easter',
                'availability' => 'in_stock',
                'is_featured' => false,
                'sales_count' => 12,
            ],

            // Mother's Day Collection
            [
                'name' => 'Кухоль "Найкраща мама"',
                'description' => 'Ніжний дизайн з серцями та написом для найкращої мами в світі.',
                'price' => 249.99,
                'stock' => 35,
                'collection' => 'mothers_day',
                'availability' => 'in_stock',
                'is_featured' => true,
                'sales_count' => 67,
            ],
            [
                'name' => 'Кухоль "Мамі з любов\'ю"',
                'description' => 'Персоналізований кухоль з місцем для фото та побажань.',
                'price' => 299.99,
                'stock' => 15,
                'collection' => 'mothers_day',
                'availability' => 'in_stock',
                'is_featured' => false,
                'sales_count' => 41,
            ],

            // Flowers Collection
            [
                'name' => 'Кухоль з трояндами',
                'description' => 'Розкішні червоні троянди на білому порцеляновому кухлі.',
                'price' => 319.99,
                'stock' => 20,
                'collection' => 'flowers',
                'availability' => 'in_stock',
                'is_featured' => true,
                'sales_count' => 56,
            ],
            [
                'name' => 'Кухоль "Польові квіти"',
                'description' => 'Романтичний дизайн з польовими квітами та метеликами.',
                'price' => 279.99,
                'stock' => 28,
                'collection' => 'flowers',
                'availability' => 'in_stock',
                'is_featured' => false,
                'sales_count' => 33,
            ],
            [
                'name' => 'Кухоль "Сакура"',
                'description' => 'Ніжна японська сакура в цвіту. Мінімалістичний стиль.',
                'price' => 339.99,
                'stock' => 12,
                'collection' => 'flowers',
                'availability' => 'in_stock',
                'is_featured' => false,
                'sales_count' => 28,
            ],

            // Animals Collection
            [
                'name' => 'Кухоль "Милі котики"',
                'description' => 'Веселі котики в різних позах. Для любителів пухнастиків.',
                'price' => 259.99,
                'stock' => 40,
                'collection' => 'animals',
                'availability' => 'in_stock',
                'is_featured' => true,
                'sales_count' => 89,
            ],
            [
                'name' => 'Кухоль "Панда"',
                'description' => 'Чорно-білий дизайн з милою пандою, що п\'є чай.',
                'price' => 269.99,
                'stock' => 25,
                'collection' => 'animals',
                'availability' => 'in_stock',
                'is_featured' => false,
                'sales_count' => 52,
            ],
            [
                'name' => 'Кухоль "Собачки"',
                'description' => 'Різні породи собак на одному кухлі. Для любителів собак.',
                'price' => 259.99,
                'stock' => 8,
                'collection' => 'animals',
                'availability' => 'in_stock',
                'is_featured' => false,
                'sales_count' => 44,
            ],

            // Travel Collection
            [
                'name' => 'Кухоль "Карта світу"',
                'description' => 'Винтажна карта світу для любителів подорожей.',
                'price' => 299.99,
                'stock' => 30,
                'collection' => 'travel',
                'availability' => 'in_stock',
                'is_featured' => false,
                'sales_count' => 36,
            ],
            [
                'name' => 'Кухоль "Париж"',
                'description' => 'Ейфелева вежа та символи Парижа на елегантному кухлі.',
                'price' => 289.99,
                'stock' => 18,
                'collection' => 'travel',
                'availability' => 'in_stock',
                'is_featured' => false,
                'sales_count' => 27,
            ],

            // Coffee Collection
            [
                'name' => 'Кухоль "Coffee lover"',
                'description' => 'Для справжніх любителів кави. З мотиваційним написом.',
                'price' => 239.99,
                'stock' => 50,
                'collection' => 'coffee',
                'availability' => 'in_stock',
                'is_featured' => true,
                'sales_count' => 95,
            ],
            [
                'name' => 'Кухоль "Еспресо"',
                'description' => 'Компактний кухоль для справжнього італійського еспресо.',
                'price' => 219.99,
                'stock' => 35,
                'collection' => 'coffee',
                'availability' => 'in_stock',
                'is_featured' => false,
                'sales_count' => 71,
            ],

            // Tea Collection
            [
                'name' => 'Кухоль "Tea time"',
                'description' => 'Елегантний дизайн для любителів чаю з ситечком.',
                'price' => 279.99,
                'stock' => 25,
                'collection' => 'tea',
                'availability' => 'in_stock',
                'is_featured' => false,
                'sales_count' => 42,
            ],
            [
                'name' => 'Кухоль "Зелений чай"',
                'description' => 'Традиційний азіатський дизайн для церемонії чаювання.',
                'price' => 299.99,
                'stock' => 0,
                'collection' => 'tea',
                'availability' => 'pre_order',
                'is_featured' => false,
                'sales_count' => 18,
            ],
        ];

        foreach ($products as $productData) {
            Product::create([
                'name' => $productData['name'],
                'slug' => Str::slug($productData['name']),
                'description' => $productData['description'],
                'price' => $productData['price'],
                'stock' => $productData['stock'],
                'category_id' => $mugsCategory->id,
                'collection' => $productData['collection'],
                'availability' => $productData['availability'],
                'is_featured' => $productData['is_featured'],
                'sales_count' => $productData['sales_count'],
            ]);
        }

        $this->command->info('Products seeded successfully with mug collections!');
    }
}
