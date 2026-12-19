<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('external_id', 100)->nullable()->unique();
            $table->string('slug', 255)->nullable()->unique();
            $table->enum('country', [
                'germany', 'canada', 'australia', 'uk', 'usa', 'netherlands',
                'france', 'sweden', 'norway', 'finland', 'denmark', 'switzerland',
                'ireland', 'new_zealand', 'singapore', 'japan', 'south_korea', 'italy', 'other'
            ])->default('germany');
            $table->enum('data_source', ['DAAD', 'manual', 'canada_official', 'konfo', 'doctum', 'qs_rankings', 'other'])->default('manual');
            $table->string('course_name', 500);
            $table->string('course_name_short', 500)->nullable();
            $table->string('academy', 500)->nullable();
            $table->string('city', 255)->nullable();
            $table->json('languages')->nullable();
            $table->json('language_level_german')->nullable();
            $table->json('language_level_english')->nullable();
            $table->string('subject', 500)->nullable();
            $table->text('tuition_fees')->nullable();
            $table->string('programme_duration', 255)->nullable();
            $table->string('beginning', 255)->nullable();
            $table->text('application_deadline')->nullable();
            $table->text('cost_string')->nullable();
            $table->enum('course_type', [1, 2, 3, 4, 5, 6, 7, 8, 56])->nullable();
            $table->boolean('is_elearning')->default(false);
            $table->boolean('is_complete_online_possible')->default(false);
            $table->text('financial_support')->nullable();
            $table->boolean('structured_research')->nullable();
            $table->json('support_international_students')->nullable();
            $table->text('link')->nullable();
            $table->text('image')->nullable();
            $table->string('request_language', 10)->default('en');
            $table->text('description')->nullable();
            $table->text('admission_requirements')->nullable();
            $table->text('language_requirements')->nullable();
            $table->text('application_documents')->nullable();
            $table->text('living_costs')->nullable();
            $table->text('scholarship_info')->nullable();
            $table->text('contact_info')->nullable();
            $table->boolean('published')->default(true);
            $table->boolean('featured')->default(false);
            $table->timestamps();

            $table->index('country');
            $table->index('course_type');
            $table->index('city');
            $table->index('subject');
            $table->index('created_at');
            $table->index(['published', 'featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
