<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country')->default('');
            $table->string('service_en')->default('');
            $table->string('service_fa')->default('');
            $table->text('description_en')->nullable();
            $table->text('description_fa')->nullable();
            $table->text('video_url')->nullable();
            $table->string('video_file')->nullable();
            $table->text('thumbnail')->nullable();
            $table->boolean('published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_testimonials');
    }
};
