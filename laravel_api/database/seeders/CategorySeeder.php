<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'slug' => 'education',
            'name_en' => 'Education',
            'name_fa' => 'آموزش',
            'description_en' => 'Articles about education and studying abroad',
            'description_fa' => 'مقالات در مورد آموزش و تحصیل در خارج از کشور',
            'published' => true,
            'sort_order' => 1,
        ]);

        Category::create([
            'slug' => 'visa',
            'name_en' => 'Visa',
            'name_fa' => 'ویزا',
            'description_en' => 'Visa guides and information',
            'description_fa' => 'راهنمای ویزا و اطلاعات مربوطه',
            'published' => true,
            'sort_order' => 2,
        ]);
    }
}
