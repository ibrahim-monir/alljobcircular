<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_search_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('context', 16)->default('active');
            $table->json('filters');
            $table->char('query_hash', 64);
            $table->timestamp('searched_at');
            $table->timestamps();
            $table->unique(['user_id', 'context', 'query_hash']);
            $table->index(['user_id', 'searched_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_search_histories');
    }
};
