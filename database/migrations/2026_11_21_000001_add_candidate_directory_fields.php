<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('headline', 160)->nullable();
            $table->string('location', 120)->nullable();
            $table->unsignedTinyInteger('experience_years')->nullable();
            $table->string('availability', 30)->nullable();
        });

        Schema::create('candidate_shortlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('candidate_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['employer_id', 'candidate_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_shortlists');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['headline', 'location', 'experience_years', 'availability']);
        });
    }
};