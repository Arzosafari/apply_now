<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('country_code', 10);
            $table->text('flag')->nullable();
            $table->text('image')->nullable();
            $table->string('name_en');
            $table->string('name_fa');
            $table->string('tagline_en', 255)->default('');
            $table->string('tagline_fa', 255)->default('');
            $table->text('overview_en')->default('');
            $table->text('overview_fa')->default('');
            $table->text('education_en')->default('');
            $table->text('education_fa')->default('');
            $table->text('universities_en')->default('[]');
            $table->text('universities_fa')->default('[]');
            $table->text('study_pathways_en')->default('[]');
            $table->text('study_pathways_fa')->default('[]');
            $table->text('work_pathways_en')->default('[]');
            $table->text('work_pathways_fa')->default('[]');
            $table->text('pr_pathways_en')->default('[]');
            $table->text('pr_pathways_fa')->default('[]');
            $table->text('family_pathways_en')->default('[]');
            $table->text('family_pathways_fa')->default('[]');
            $table->text('investment_pathways_en')->default('[]');
            $table->text('investment_pathways_fa')->default('[]');
            $table->text('highlights_en')->default('[]');
            $table->text('highlights_fa')->default('[]');
            $table->text('eligibility_en')->default('[]');
            $table->text('eligibility_fa')->default('[]');
            $table->text('documents_en')->default('[]');
            $table->text('documents_fa')->default('[]');
            $table->text('process_en')->default('[]');
            $table->text('process_fa')->default('[]');
            $table->string('seo_title_en', 255)->nullable();
            $table->string('seo_title_fa', 255)->nullable();
            $table->text('seo_description_en')->nullable();
            $table->text('seo_description_fa')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
