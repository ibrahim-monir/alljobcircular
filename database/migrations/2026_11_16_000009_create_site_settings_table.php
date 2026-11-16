<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->string('hero_eyebrow', 120);
            $table->string('hero_title', 180);
            $table->string('hero_subtitle', 250);
            $table->string('featured_jobs_heading', 120);
            $table->string('latest_jobs_heading', 120);
            $table->timestamps();
        });

        DB::table('site_settings')->insert([
            'id' => 1,
            'hero_eyebrow' => 'Your Career, Your Future',
            'hero_title' => 'আপনার স্বপ্নের চাকরি খুঁজুন',
            'hero_subtitle' => 'বাংলাদেশের সর্বশেষ চাকরির বিজ্ঞপ্তি এক জায়গায়',
            'featured_jobs_heading' => 'Featured Jobs',
            'latest_jobs_heading' => 'সর্বশেষ চাকরির বিজ্ঞপ্তি',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
