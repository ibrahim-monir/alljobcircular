<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_categories', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_id')->nullable()->after('id');
            $table->foreign('parent_id')->references('id')->on('job_categories')->restrictOnDelete();
            $table->unique(['parent_id', 'name'], 'job_categories_parent_name_unique');
            $table->dropUnique('job_categories_name_unique');
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_id')->nullable()->after('id');
            $table->string('level', 20)->default('other')->after('name');
            $table->foreign('parent_id')->references('id')->on('locations')->restrictOnDelete();
            $table->unique(['parent_id', 'name'], 'locations_parent_name_unique');
            $table->dropUnique('locations_name_unique');
        });

        Schema::table('jobs', function (Blueprint $table) {
            $table->string('subcategory', 100)->nullable()->after('category');
            $table->string('district', 160)->nullable()->after('location');
            $table->string('upazila', 160)->nullable()->after('district');
            $table->index(['district', 'upazila'], 'jobs_district_upazila_index');
        });
    }

    public function down(): void
    {
        foreach (['job_categories', 'locations'] as $tableName) {
            if (DB::table($tableName)->select('name')->groupBy('name')->havingRaw('COUNT(*) > 1')->exists()) {
                throw new \RuntimeException("Cannot roll back {$tableName} hierarchy while duplicate names exist.");
            }
        }

        Schema::table('jobs', function (Blueprint $table) {
            $table->dropIndex('jobs_district_upazila_index');
            $table->dropColumn(['subcategory', 'district', 'upazila']);
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->unique('name', 'locations_name_unique');
            $table->dropForeign(['parent_id']);
            $table->dropUnique('locations_parent_name_unique');
            $table->dropColumn(['parent_id', 'level']);
        });

        Schema::table('job_categories', function (Blueprint $table) {
            $table->unique('name', 'job_categories_name_unique');
            $table->dropForeign(['parent_id']);
            $table->dropUnique('job_categories_parent_name_unique');
            $table->dropColumn('parent_id');
        });
    }
};
