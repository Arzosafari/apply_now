<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix empty strings before making nullable
        DB::statement('UPDATE experts SET years_experience = NULL WHERE years_experience = "" OR years_experience = 0');
        DB::statement('UPDATE experts SET expertise_en = NULL WHERE expertise_en = ""');
        DB::statement('UPDATE experts SET expertise_fa = NULL WHERE expertise_fa = ""');
        DB::statement('UPDATE experts SET bio_en = NULL WHERE bio_en = ""');
        DB::statement('UPDATE experts SET bio_fa = NULL WHERE bio_fa = ""');
        DB::statement('UPDATE experts SET photo = NULL WHERE photo = ""');

        DB::statement('ALTER TABLE experts MODIFY expertise_en TEXT NULL');
        DB::statement('ALTER TABLE experts MODIFY expertise_fa TEXT NULL');
        DB::statement('ALTER TABLE experts MODIFY bio_en TEXT NULL');
        DB::statement('ALTER TABLE experts MODIFY bio_fa TEXT NULL');
        DB::statement('ALTER TABLE experts MODIFY photo VARCHAR(255) NULL');
        DB::statement('ALTER TABLE experts MODIFY years_experience INT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE experts MODIFY expertise_en TEXT NOT NULL');
        DB::statement('ALTER TABLE experts MODIFY expertise_fa TEXT NOT NULL');
        DB::statement('ALTER TABLE experts MODIFY bio_en TEXT NOT NULL');
        DB::statement('ALTER TABLE experts MODIFY bio_fa TEXT NOT NULL');
        DB::statement('ALTER TABLE experts MODIFY photo VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE experts MODIFY years_experience INT NOT NULL');
    }
};
