<?php

namespace Tests\Feature;

use App\Services\AdminBackupManager;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminBackupManagerTest extends TestCase
{
    public function test_full_backup_restores_database_and_uploaded_files(): void
    {
        $directory = storage_path('framework/testing/admin-backup-'.Str::uuid());
        $databasePath = $directory.DIRECTORY_SEPARATOR.'database.sqlite';
        $originalDefault = config('database.default');
        $originalSqliteDatabase = config('database.connections.sqlite.database');
        $originalLocalRoot = config('filesystems.disks.local.root');
        $originalPublicRoot = config('filesystems.disks.public.root');
        File::ensureDirectoryExists($directory);

        try {
            touch($databasePath);
            Config::set('database.default', 'sqlite');
            Config::set('database.connections.sqlite.database', $databasePath);
            Config::set('filesystems.disks.local.root', $directory.DIRECTORY_SEPARATOR.'private');
            Config::set('filesystems.disks.public.root', $directory.DIRECTORY_SEPARATOR.'public');
            DB::purge('sqlite');
            Storage::forgetDisk('local');
            Storage::forgetDisk('public');

            DB::statement('CREATE TABLE backup_probe (id INTEGER PRIMARY KEY, value TEXT NOT NULL)');
            DB::table('backup_probe')->insert(['value' => 'original']);
            Storage::disk('local')->put('cvs/original.txt', 'private original');
            Storage::disk('public')->put('logos/original.txt', 'public original');

            $backupManager = app(AdminBackupManager::class);
            $filename = $backupManager->create();

            DB::table('backup_probe')->update(['value' => 'changed']);
            Storage::disk('local')->put('cvs/after-backup.txt', 'new private file');
            Storage::disk('public')->put('logos/after-backup.txt', 'new public file');

            $safetyBackup = $backupManager->restore($filename);

            $this->assertSame('original', DB::table('backup_probe')->value('value'));
            $this->assertSame('private original', Storage::disk('local')->get('cvs/original.txt'));
            $this->assertSame('public original', Storage::disk('public')->get('logos/original.txt'));
            Storage::disk('local')->assertMissing('cvs/after-backup.txt');
            Storage::disk('public')->assertMissing('logos/after-backup.txt');
            Storage::disk('local')->assertExists('admin-backups/'.$filename);
            Storage::disk('local')->assertExists('admin-backups/'.$safetyBackup);
        } finally {
            DB::purge('sqlite');
            Config::set('database.default', $originalDefault);
            Config::set('database.connections.sqlite.database', $originalSqliteDatabase);
            Config::set('filesystems.disks.local.root', $originalLocalRoot);
            Config::set('filesystems.disks.public.root', $originalPublicRoot);
            Storage::forgetDisk('local');
            Storage::forgetDisk('public');
            File::deleteDirectory($directory);
        }
    }
}
