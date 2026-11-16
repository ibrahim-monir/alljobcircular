<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('jobs', function(Blueprint $table) {
  $table->id(); $table->foreignId('employer_id')->constrained('users')->cascadeOnDelete();
  $table->string('company_name'); $table->string('title'); $table->string('slug')->unique(); $table->string('category');
  $table->string('job_type'); $table->string('location'); $table->string('salary')->nullable(); $table->unsignedInteger('vacancies')->nullable();
  $table->string('education')->nullable(); $table->string('experience')->nullable(); $table->longText('description'); $table->longText('requirements')->nullable();
  $table->date('deadline'); $table->enum('status',['draft','pending','published','rejected','expired'])->default('pending');
  $table->boolean('featured')->default(false); $table->timestamps();
  $table->index(['status','deadline']); $table->index(['category','location']);
 }); }
 public function down(): void { Schema::dropIfExists('jobs'); }
};
