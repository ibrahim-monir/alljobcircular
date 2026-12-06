<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE applications MODIFY status ENUM('submitted','reviewing','shortlisted','interview','rejected','selected') NOT NULL DEFAULT 'submitted'");
        }
    }

    public function down(): void
    {
        DB::table('applications')->where('status', 'interview')->update(['status' => 'shortlisted']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE applications MODIFY status ENUM('submitted','reviewing','shortlisted','rejected','selected') NOT NULL DEFAULT 'submitted'");
        }
    }
};
