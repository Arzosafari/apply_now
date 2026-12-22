<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OfficialFaq;

class OfficialFaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OfficialFaq::create([
            'question_en' => 'How do I apply?',
            'question_fa' => 'چگونه درخواست دهم؟',
            'answer_en' => 'Fill out the application form and submit required documents.',
            'answer_fa' => 'فرم درخواست را پر کنید و مدارک مورد نیاز را ارسال کنید.',
            'category' => 'general',
            'published' => true,
            'sort_order' => 1,
        ]);

        OfficialFaq::create([
            'question_en' => 'What documents do I need?',
            'question_fa' => 'چه مدارکی نیاز دارم؟',
            'answer_en' => 'You will need your passport, academic transcripts, and language test scores.',
            'answer_fa' => 'شما به پاسپورت، ریز نمرات تحصیلی و نمرات آزمون زبان نیاز دارید.',
            'category' => 'general',
            'published' => true,
            'sort_order' => 2,
        ]);
    }
}
