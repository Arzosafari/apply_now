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
        Schema::create('official_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question_en');
            $table->string('question_fa');
            $table->text('answer_en');
            $table->text('answer_fa');
            $table->string('category')->default('general');
            $table->boolean('published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('official_faqs');
    }
};
