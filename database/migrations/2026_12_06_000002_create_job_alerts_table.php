<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('keywords', 120)->nullable();
            $table->string('category', 100)->nullable();
            $table->string('location', 160)->nullable();
            $table->char('criteria_hash', 64);
            $table->timestamps();
            $table->unique(['user_id', 'criteria_hash']);
            $table->index(['category', 'location']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_alerts');
    }
};
