<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Article::create([
            'slug' => 'study-germany',
            'title_en' => 'Study in Germany',
            'title_fa' => 'تحصیل در آلمان',
            'excerpt_en' => 'Learn about studying in Germany',
            'excerpt_fa' => 'در مورد تحصیل در آلمان بدانید',
            'content_en' => 'Full article content about studying in Germany...',
            'content_fa' => 'محتوای کامل مقاله در مورد تحصیل در آلمان...',
            'image' => '/images/destination-germany.jpg',
            'published' => true,
            'status' => 'published',
            'featured' => true,
            'category_id' => 1,
            'category_name_en' => 'Education',
            'category_name_fa' => 'آموزش',
            'category_slug' => 'education',
            'author' => null,
            'reading_minutes' => 5,
            'published_at' => now(),
            'seo_title_en' => 'Study in Germany',
            'seo_title_fa' => 'تحصیل در آلمان',
            'seo_description_en' => 'Guide to studying in Germany',
            'seo_description_fa' => 'راهنمای تحصیل در آلمان',
        ]);

        Article::create([
            'slug' => 'canada-visa-guide',
            'title_en' => 'Canada Visa Guide',
            'title_fa' => 'راهنمای ویزای کانادا',
            'excerpt_en' => 'Complete guide to Canadian visa application',
            'excerpt_fa' => 'راهنمای کامل درخواست ویزای کانادا',
            'content_en' => 'Full content about Canada visa application...',
            'content_fa' => 'محتوای کامل در مورد درخواست ویزای کانادا...',
            'image' => '/images/destination-canada.jpg',
            'published' => true,
            'status' => 'published',
            'featured' => false,
            'category_id' => 2,
            'category_name_en' => 'Visa',
            'category_name_fa' => 'ویزا',
            'category_slug' => 'visa',
            'author' => null,
            'reading_minutes' => 8,
            'published_at' => now(),
            'seo_title_en' => 'Canada Visa Guide',
            'seo_title_fa' => 'راهنمای ویزای کانادا',
            'seo_description_en' => 'How to apply for Canadian visa',
            'seo_description_fa' => 'چگونه برای ویزای کانادا درخواست دهید',
        ]);
    }
}
