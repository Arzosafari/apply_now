<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category_en', 100)->default('Immigration');
            $table->string('category_fa', 100)->default('مهاجرت');
            $table->string('icon', 50)->default('globe');
            $table->text('image')->nullable();
            $table->string('title_en');
            $table->string('title_fa');
            $table->text('short_en');
            $table->text('short_fa');
            $table->text('description_en')->default('');
            $table->text('description_fa')->default('');
            $table->text('eligibility_en')->default('[]');
            $table->text('eligibility_fa')->default('[]');
            $table->text('documents_en')->default('[]');
            $table->text('documents_fa')->default('[]');
            $table->text('process_en')->default('[]');
            $table->text('process_fa')->default('[]');
            $table->text('benefits_en')->default('[]');
            $table->text('benefits_fa')->default('[]');
            $table->text('faqs_en')->default('[]');
            $table->text('faqs_fa')->default('[]');
            $table->text('timeline_en')->nullable();
            $table->text('timeline_fa')->nullable();
            $table->string('seo_title_en', 255)->nullable();
            $table->string('seo_title_fa', 255)->nullable();
            $table->text('seo_description_en')->nullable();
            $table->text('seo_description_fa')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['published', 'sort_order']);
            $table->index('category_en');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
