<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('role_en');
            $table->string('role_fa');
            $table->text('expertise_en')->default('');
            $table->text('expertise_fa')->default('');
            $table->text('bio_en')->default('');
            $table->text('bio_fa')->default('');
            $table->text('languages_en')->default('[]');
            $table->text('languages_fa')->default('[]');
            $table->text('photo')->nullable();
            $table->text('linkedin_url')->nullable();
            $table->string('years_experience', 50)->nullable();
            $table->boolean('is_demo')->default(false);
            $table->boolean('published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experts');
    }
};
