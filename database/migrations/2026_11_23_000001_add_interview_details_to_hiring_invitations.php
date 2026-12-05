<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hiring_invitations', function (Blueprint $table) {
            $table->foreignId('job_id')->nullable()->after('candidate_id')->constrained('jobs')->nullOnDelete();
            $table->string('interview_type', 20)->nullable()->after('message');
            $table->dateTime('interview_at')->nullable()->after('interview_type');
            $table->string('interview_location', 500)->nullable()->after('interview_at');
        });
    }

    public function down(): void
    {
        Schema::table('hiring_invitations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('job_id');
            $table->dropColumn(['interview_type', 'interview_at', 'interview_location']);
        });
    }
};
