<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Government job circulars.
 *
 * Additive only: new nullable columns plus making companies.phone nullable
 * (government offices added by an admin may have no SMS-capable number).
 * No existing column or row is dropped or rewritten.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (! Schema::hasColumn('companies', 'type')) {
                $table->string('type', 20)->default('private')->after('name');
            }
            $table->string('phone', 20)->nullable()->change();
        });

        $columns = [
            'circular_no' => fn (Blueprint $t) => $t->string('circular_no', 191)->nullable()->after('company_name'),
            'application_start_at' => fn (Blueprint $t) => $t->dateTime('application_start_at')->nullable()->after('deadline'),
            'deadline_time' => fn (Blueprint $t) => $t->time('deadline_time')->nullable()->after('deadline'),
            'apply_url' => fn (Blueprint $t) => $t->string('apply_url', 500)->nullable()->after('application_method'),
            'source_url' => fn (Blueprint $t) => $t->string('source_url', 500)->nullable()->after('apply_url'),
            'circular_file_path' => fn (Blueprint $t) => $t->string('circular_file_path')->nullable()->after('source_url'),
            'age_limit' => fn (Blueprint $t) => $t->string('age_limit', 191)->nullable()->after('experience'),
            'application_fee' => fn (Blueprint $t) => $t->string('application_fee', 191)->nullable()->after('age_limit'),
            'posts' => fn (Blueprint $t) => $t->json('posts')->nullable()->after('vacancies'),
        ];

        foreach ($columns as $name => $add) {
            if (! Schema::hasColumn('jobs', $name)) {
                Schema::table('jobs', fn (Blueprint $table) => $add($table));
            }
        }
    }

    public function down(): void
    {
        foreach (['circular_no', 'application_start_at', 'deadline_time', 'apply_url', 'source_url', 'circular_file_path', 'age_limit', 'application_fee', 'posts'] as $name) {
            if (Schema::hasColumn('jobs', $name)) {
                Schema::table('jobs', fn (Blueprint $table) => $table->dropColumn($name));
            }
        }

        if (Schema::hasColumn('companies', 'type')) {
            Schema::table('companies', fn (Blueprint $table) => $table->dropColumn('type'));
        }
    }
};
