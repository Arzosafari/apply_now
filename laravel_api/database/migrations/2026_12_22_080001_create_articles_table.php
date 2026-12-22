<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_en');
            $table->string('title_fa');
            $table->text('excerpt_en');
            $table->text('excerpt_fa');
            $table->longText('content_en');
            $table->longText('content_fa');
            $table->string('image')->nullable();
            $table->boolean('published')->default(true);
            $table->string('status')->default('published');
            $table->boolean('featured')->default(false);
            $table->foreignId('category_id')->nullable();
            $table->string('category_name_en')->nullable();
            $table->string('category_name_fa')->nullable();
            $table->string('category_slug')->nullable();
            $table->string('author')->nullable();
            $table->integer('reading_minutes')->default(5);
            $table->timestamp('published_at')->nullable();
            $table->string('seo_title_en')->nullable();
            $table->string('seo_title_fa')->nullable();
            $table->text('seo_description_en')->nullable();
            $table->text('seo_description_fa')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
