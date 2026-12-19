<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 50)->unique();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 50);
            $table->enum('contact_method', ['email', 'phone', 'whatsapp'])->default('email');
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->foreignId('destination_id')->nullable()->constrained('destinations')->nullOnDelete();
            $table->string('education_level', 255)->nullable();
            $table->text('message')->nullable();
            $table->date('preferred_date')->nullable();
            $table->boolean('privacy_consent')->default(false);
            $table->enum('status', ['pending', 'under_review', 'contacted', 'in_progress', 'approved', 'rejected', 'completed'])->default('pending');
            $table->string('source', 50)->default('website');
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('service_id');
            $table->index('destination_id');
            $table->index('email');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
