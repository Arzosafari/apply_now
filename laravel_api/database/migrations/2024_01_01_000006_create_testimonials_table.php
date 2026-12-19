<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country', 255)->default('');
            $table->string('service_en', 255)->default('');
            $table->string('service_fa', 255)->default('');
            $table->text('quote_en');
            $table->text('quote_fa');
            $table->text('photo')->nullable();
            $table->integer('rating')->default(5);
            $table->boolean('is_demo')->default(true);
            $table->boolean('published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
