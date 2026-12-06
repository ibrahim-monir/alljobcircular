<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('publication_notice_sent_at')->nullable();
            $table->timestamp('deadline_reminder_sent_at')->nullable();
            $table->boolean('urgent')->default(false);
            $table->boolean('verified')->default(false);
            $table->boolean('possible_duplicate')->default(false);
            $table->foreignId('duplicate_of_job_id')->nullable()->constrained('jobs')->nullOnDelete();
            $table->index(['status', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropForeign(['duplicate_of_job_id']);
            $table->dropIndex(['status', 'scheduled_at']);
            $table->dropColumn([
                'scheduled_at',
                'publication_notice_sent_at',
                'deadline_reminder_sent_at',
                'urgent',
                'verified',
                'possible_duplicate',
                'duplicate_of_job_id',
            ]);
        });
    }
};
