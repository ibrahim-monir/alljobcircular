<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160)->unique();
            $table->timestamps();
        });

        $now = now();
        foreach (['Bank', 'Education', 'Engineering', 'Government', 'Healthcare', 'IT', 'International', 'Marketing', 'NGO', 'Private', 'Sales'] as $name) {
            DB::table('job_categories')->insertOrIgnore(['name' => $name, 'created_at' => $now, 'updated_at' => $now]);
        }

        foreach (['Barishal', 'Chattogram', 'Dhaka', 'Khulna', 'Mymensingh', 'Rajshahi', 'Rangpur', 'Remote', 'Sylhet'] as $name) {
            DB::table('locations')->insertOrIgnore(['name' => $name, 'created_at' => $now, 'updated_at' => $now]);
        }

        foreach (DB::table('jobs')->select('category')->distinct()->whereNotNull('category')->pluck('category') as $name) {
            DB::table('job_categories')->insertOrIgnore(['name' => $name, 'created_at' => $now, 'updated_at' => $now]);
        }

        foreach (DB::table('jobs')->select('location')->distinct()->whereNotNull('location')->pluck('location') as $name) {
            DB::table('locations')->insertOrIgnore(['name' => $name, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
        Schema::dropIfExists('job_categories');
    }
};
