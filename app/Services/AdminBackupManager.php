<?php

namespace App\Services;

use Illuminate\Support\ConfigurationUrlParser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;
use Throwable;
use ZipArchive;

class AdminBackupManager
{
    private const BACKUP_DIRECTORY = 'admin-backups';

    public function all(): array
    {
        $disk = Storage::disk('local');
        $files = $disk->files(self::BACKUP_DIRECTORY);

        return collect($files)
            ->filter(fn (string $file) => str_ends_with(strtolower($file), '.zip'))
            ->map(fn (string $file) => [
                'filename' => basename($file),
                'size' => $disk->size($file),
                'modified_at' => $disk->lastModified($file),
            ])
            ->sortByDesc('modified_at')
            ->values()
            ->all();
    }

    public function downloadPath(string $filename): string
    {
        return $this->archivePath($filename);
    }

    public function create(): string
    {
        $this->ensureZipAvailable();

        $id = (string) Str::uuid();
        $workDirectory = storage_path('framework/cache/admin-backup-'.$id);
        $archiveRelativePath = self::BACKUP_DIRECTORY.'/'.$id.'.zip';
        $archivePath = Storage::disk('local')->path($archiveRelativePath);
        File::ensureDirectoryExists($workDirectory);
        Storage::disk('local')->makeDirectory(self::BACKUP_DIRECTORY);

        try {
            $driver = $this->databaseDriver();
            $databaseEntry = $driver === 'sqlite' ? 'database/database.sqlite' : 'database/database.sql';
            $databasePath = $workDirectory.DIRECTORY_SEPARATOR.basename($databaseEntry);

            if ($driver === 'sqlite') {
                $this->dumpSqlite($databasePath);
            } else {
                $this->dumpMysql($databasePath, $workDirectory);
            }

            $zip = new ZipArchive;
            if ($zip->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Could not create the backup archive.');
            }

            try {
                if (! $zip->addFile($databasePath, $databaseEntry)) {
                    throw new RuntimeException('Could not add the database dump to the backup.');
                }

                $fileCount = $this->addUploadedFiles($zip);
                $manifest = [
                    'format_version' => 1,
                    'created_at' => now()->toIso8601String(),
                    'database_driver' => $driver,
                    'database_entry' => $databaseEntry,
                    'includes_uploaded_files' => true,
                    'uploaded_file_count' => $fileCount,
                ];
                if (! $zip->addFromString('manifest.json', json_encode($manifest, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT))) {
                    throw new RuntimeException('Could not add the backup manifest.');
                }
            } finally {
                $zip->close();
            }
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($archiveRelativePath);
            throw $exception;
        } finally {
            File::deleteDirectory($workDirectory);
        }

        return basename($archiveRelativePath);
    }

    public function restore(string $filename): string
    {
        $this->ensureZipAvailable();
        $archiveRelativePath = $this->archivePath($filename);
        $archivePath = Storage::disk('local')->path($archiveRelativePath);
        $workDirectory = storage_path('framework/cache/admin-restore-'.Str::uuid());
        File::ensureDirectoryExists($workDirectory);

        try {
            $zip = new ZipArchive;
            if ($zip->open($archivePath) !== true) {
                throw new RuntimeException('The selected backup archive cannot be opened.');
            }

            try {
                $manifestContents = $zip->getFromName('manifest.json');
                $manifest = is_string($manifestContents) ? json_decode($manifestContents, true, 512, JSON_THROW_ON_ERROR) : null;
                if (! is_array($manifest)
                    || ($manifest['format_version'] ?? null) !== 1
                    || ($manifest['database_driver'] ?? null) !== $this->databaseDriver()
                    || empty($manifest['includes_uploaded_files'])) {
                    throw new RuntimeException('The selected file is not a compatible full-site backup.');
                }

                $databaseEntry = $manifest['database_entry'] ?? null;
                $expectedEntry = $this->databaseDriver() === 'sqlite' ? 'database/database.sqlite' : 'database/database.sql';
                if ($databaseEntry !== $expectedEntry || $zip->locateName($expectedEntry) === false) {
                    throw new RuntimeException('The backup does not contain a valid database dump.');
                }

                $databasePath = $workDirectory.DIRECTORY_SEPARATOR.basename($expectedEntry);
                $this->copyZipEntryToFile($zip, $expectedEntry, $databasePath);
                $this->validateUploadedFileEntries($zip);

                $safetyBackup = $this->create();
                if ($this->databaseDriver() === 'sqlite') {
                    $this->restoreSqlite($databasePath);
                } else {
                    $this->restoreMysql($databasePath, $workDirectory);
                }

                $this->restoreUploadedFiles($zip);
            } finally {
                $zip->close();
            }
        } finally {
            File::deleteDirectory($workDirectory);
        }

        return $safetyBackup;
    }

    private function addUploadedFiles(ZipArchive $zip): int
    {
        $count = 0;
        foreach (['local', 'public'] as $diskName) {
            $disk = Storage::disk($diskName);
            foreach ($disk->allFiles() as $file) {
                if ($diskName === 'local' && str_starts_with($file, self::BACKUP_DIRECTORY.'/')) {
                    continue;
                }

                if (! $zip->addFile($disk->path($file), 'uploads/'.$diskName.'/'.$file)) {
                    throw new RuntimeException('Could not add an uploaded file to the backup.');
                }
                $count++;
            }
        }

        return $count;
    }

    private function dumpMysql(string $destination, string $workDirectory): void
    {
        $connection = $this->databaseConfiguration();
        $binary = $this->mysqlBinary('dump');
        $optionFile = $this->mysqlOptionFile($connection, $workDirectory);
        $process = new Process([
            $binary,
            '--defaults-extra-file='.$optionFile,
            '--single-transaction',
            '--routines',
            '--triggers',
            '--events',
            '--add-drop-table',
            $connection['database'],
            '--result-file='.$destination,
        ]);
        $process->setTimeout(3600);

        try {
            $process->run();
            if (! $process->isSuccessful() || ! is_file($destination) || filesize($destination) === 0) {
                throw new RuntimeException('MySQL backup failed: '.trim($process->getErrorOutput()));
            }
        } finally {
            File::delete($optionFile);
        }
    }

    private function restoreMysql(string $source, string $workDirectory): void
    {
        $connection = $this->databaseConfiguration();
        $binary = $this->mysqlBinary('client');
        $optionFile = $this->mysqlOptionFile($connection, $workDirectory);
        $input = fopen($source, 'rb');
        if ($input === false) {
            File::delete($optionFile);
            throw new RuntimeException('Could not read the database dump from the backup.');
        }

        $process = new Process([
            $binary,
            '--defaults-extra-file='.$optionFile,
            '--database='.$connection['database'],
        ]);
        $process->setInput($input);
        $process->setTimeout(3600);

        try {
            $process->run();
            if (! $process->isSuccessful()) {
                throw new RuntimeException('MySQL restore failed: '.trim($process->getErrorOutput()));
            }
        } finally {
            fclose($input);
            File::delete($optionFile);
        }
    }

    private function dumpSqlite(string $destination): void
    {
        $database = $this->databaseConfiguration()['database'];
        if ($database === ':memory:' || ! is_file($database)) {
            throw new RuntimeException('SQLite backups require a file-based database.');
        }

        $pdo = DB::connection()->getPdo();
        $quotedDestination = $pdo->quote($destination);
        if ($quotedDestination === false) {
            throw new RuntimeException('Could not prepare the SQLite backup destination.');
        }

        DB::statement('VACUUM INTO '.$quotedDestination);
        if (! is_file($destination) || filesize($destination) === 0) {
            throw new RuntimeException('SQLite backup failed.');
        }
    }

    private function restoreSqlite(string $source): void
    {
        $connectionName = config('database.default');
        $database = $this->databaseConfiguration()['database'];
        if ($database === ':memory:' || ! is_file($source)) {
            throw new RuntimeException('SQLite restore requires a file-based database.');
        }

        DB::purge($connectionName);
        if (! copy($source, $database)) {
            throw new RuntimeException('Could not replace the SQLite database from the backup.');
        }
        DB::reconnect($connectionName);
    }

    private function mysqlOptionFile(array $connection, string $workDirectory): string
    {
        $lines = ['[client]'];
        foreach (['host' => 'host', 'port' => 'port', 'user' => 'username', 'password' => 'password', 'socket' => 'unix_socket'] as $option => $key) {
            if (isset($connection[$key]) && $connection[$key] !== '') {
                $value = str_replace(
                    ['\\', '"', "\n", "\r", "\t"],
                    ['\\\\', '\\"', '\\n', '\\r', '\\t'],
                    (string) $connection[$key],
                );
                $lines[] = $option.'="'.$value.'"';
            }
        }
        $lines[] = 'default-character-set=utf8mb4';

        $path = $workDirectory.DIRECTORY_SEPARATOR.'mysql-client.cnf';
        if (File::put($path, implode(PHP_EOL, $lines).PHP_EOL) === false) {
            throw new RuntimeException('Could not create a temporary MySQL client configuration.');
        }
        if (PHP_OS_FAMILY !== 'Windows' && ! chmod($path, 0600)) {
            File::delete($path);
            throw new RuntimeException('Could not secure the temporary MySQL client configuration.');
        }

        return $path;
    }

    private function mysqlBinary(string $tool): string
    {
        $key = $tool === 'dump' ? 'mysql_dump_binary' : 'mysql_client_binary';
        $configuredBinary = config('backups.'.$key, $tool === 'dump' ? 'mysqldump' : 'mysql');
        if (is_file($configuredBinary)) {
            return $configuredBinary;
        }

        $found = (new ExecutableFinder)->find($configuredBinary);
        if ($found !== null) {
            return $found;
        }

        if (PHP_OS_FAMILY === 'Windows') {
            $laragonRoot = dirname(dirname(base_path()));
            $name = $tool === 'dump' ? 'mysqldump.exe' : 'mysql.exe';
            $candidates = glob($laragonRoot.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.'mysql'.DIRECTORY_SEPARATOR.'*'.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.$name);
            if ($candidates !== false && $candidates !== []) {
                sort($candidates);

                return end($candidates);
            }
        }

        $setting = $tool === 'dump' ? 'BACKUP_MYSQL_DUMP_BINARY' : 'BACKUP_MYSQL_CLIENT_BINARY';
        throw new RuntimeException('MySQL backup utility not found. Set '.$setting.' to its executable path.');
    }

    private function databaseDriver(): string
    {
        $driver = $this->databaseConfiguration()['driver'];
        if (! in_array($driver, ['mysql', 'mariadb', 'sqlite'], true)) {
            throw new RuntimeException('Backups are not supported for the configured database driver.');
        }

        return $driver === 'mariadb' ? 'mysql' : $driver;
    }

    private function databaseConfiguration(): array
    {
        $name = config('database.default');
        $connection = config('database.connections.'.$name);
        if (! is_array($connection)) {
            throw new RuntimeException('The configured database connection is unavailable.');
        }

        return (new ConfigurationUrlParser)->parseConfiguration($connection);
    }

    private function archivePath(string $filename): string
    {
        abort_unless(preg_match('/\A[a-f0-9-]{36}\.zip\z/i', $filename) === 1, 404);
        $path = self::BACKUP_DIRECTORY.'/'.$filename;
        abort_unless(Storage::disk('local')->exists($path), 404);

        return $path;
    }

    private function validateUploadedFileEntries(ZipArchive $zip): void
    {
        for ($index = 0; $index < $zip->numFiles; $index++) {
            $name = $zip->getNameIndex($index);
            if (! is_string($name) || ! str_starts_with($name, 'uploads/')) {
                continue;
            }

            $normalized = str_replace('\\', '/', $name);
            if (! preg_match('#\Auploads/(local|public)/(.+)\z#', $normalized, $matches)
                || str_starts_with($matches[2], '/')
                || preg_match('/\A[A-Za-z]:/', $matches[2])
                || preg_match('#(?:^|/)\.\.?(?:/|$)#', $matches[2])) {
                throw new RuntimeException('The backup contains an invalid uploaded-file path.');
            }
        }
    }

    private function restoreUploadedFiles(ZipArchive $zip): void
    {
        $entries = [];
        for ($index = 0; $index < $zip->numFiles; $index++) {
            $name = $zip->getNameIndex($index);
            if (! is_string($name) || ! str_starts_with($name, 'uploads/')) {
                continue;
            }

            preg_match('#\Auploads/(local|public)/(.+)\z#', str_replace('\\', '/', $name), $matches);
            $entries[] = [$matches[1], $matches[2], $name];
        }

        foreach (['local', 'public'] as $diskName) {
            $disk = Storage::disk($diskName);
            foreach ($disk->allFiles() as $file) {
                if ($diskName === 'local' && str_starts_with($file, self::BACKUP_DIRECTORY.'/')) {
                    continue;
                }
                if (! $disk->delete($file)) {
                    throw new RuntimeException('Could not clear existing uploaded files before restore.');
                }
            }
        }

        foreach ($entries as [$diskName, $relativePath, $archiveName]) {
            $stream = $zip->getStream($archiveName);
            if ($stream === false) {
                throw new RuntimeException('Could not read an uploaded file from the backup.');
            }

            try {
                if (! Storage::disk($diskName)->put($relativePath, $stream)) {
                    throw new RuntimeException('Could not restore an uploaded file from the backup.');
                }
            } finally {
                fclose($stream);
            }
        }
    }

    private function copyZipEntryToFile(ZipArchive $zip, string $entry, string $destination): void
    {
        $input = $zip->getStream($entry);
        if ($input === false) {
            throw new RuntimeException('Could not read the database dump from the backup.');
        }

        $output = fopen($destination, 'wb');
        if ($output === false) {
            fclose($input);
            throw new RuntimeException('Could not prepare the database dump for restore.');
        }

        try {
            if (stream_copy_to_stream($input, $output) === false) {
                throw new RuntimeException('Could not extract the database dump from the backup.');
            }
        } finally {
            fclose($input);
            fclose($output);
        }
    }

    private function ensureZipAvailable(): void
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('The PHP ZIP extension is required for backups.');
        }
    }
}
