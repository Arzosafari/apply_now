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
            $table->string('external_id')->nullable();
            $table->string('slug')->nullable();
            $table->enum('country', ['germany', 'canada', 'australia', 'uk', 'usa', 'netherlands', 'france', 'sweden', 'norway', 'finland', 'denmark', 'switzerland', 'ireland', 'new_zealand', 'singapore', 'japan', 'south_korea', 'other'])->nullable();
            $table->string('data_source')->nullable();
            $table->string('course_name')->nullable();
            $table->string('course_name_short')->nullable();
            $table->string('academy')->nullable();
            $table->string('city')->nullable();
            $table->text('languages')->nullable();
            $table->string('language_level_german')->nullable();
            $table->string('language_level_english')->nullable();
            $table->string('subject')->nullable();
            $table->text('tuition_fees')->nullable();
            $table->string('programme_duration')->nullable();
            $table->string('beginning')->nullable();
            $table->text('application_deadline')->nullable();
            $table->string('cost_string')->nullable();
            $table->tinyInteger('course_type')->unsigned()->nullable();
            $table->boolean('is_elearning')->default(false);
            $table->boolean('is_complete_online_possible')->default(false);
            $table->text('financial_support')->nullable();
            $table->text('structured_research')->nullable();
            $table->text('support_international_students')->nullable();
            $table->text('link')->nullable();
            $table->text('image')->nullable();
            $table->string('request_language')->nullable();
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
            $table->index('data_source');
            $table->index('published');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
