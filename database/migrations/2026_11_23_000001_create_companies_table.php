<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('companies')) {
            Schema::create('companies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('name', 160);
                $table->string('phone', 20);
                $table->string('email')->nullable();
                $table->string('website')->nullable();
                $table->string('address')->nullable();
                $table->text('description')->nullable();
                $table->timestamp('phone_verified_at')->nullable();
                $table->string('otp_hash')->nullable();
                $table->timestamp('otp_expires_at')->nullable();
                $table->timestamp('otp_sent_at')->nullable();
                $table->unsignedTinyInteger('otp_attempts')->default(0);
                $table->timestamps();
                $table->index(['user_id', 'phone_verified_at']);
            });
        }

        if (! Schema::hasColumn('jobs', 'company_id')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->foreignId('company_id')->nullable()->after('employer_id')->constrained('companies')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('jobs', 'company_id')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->dropConstrainedForeignId('company_id');
            });
        }
        Schema::dropIfExists('companies');
    }
};
