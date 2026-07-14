<?php

declare(strict_types=1);

namespace App\Services\Security;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

final class SecureDatabaseBackupService
{
    private const FORMAT = 'cloud-ehr-ng-encrypted-backup-v1';

    /**
     * @return array{disk: string, path: string, manifest_path: string, hash: string, rows: int, tables: array<string, int>}
     */
    public function create(?string $disk = null): array
    {
        $disk ??= (string) config('security.backups.disk', 'local');
        $directory = trim((string) config('security.backups.path', 'backups/database'), '/');
        $filename = 'cloud-ehr-ng-'.now()->format('Ymd-His').'-'.Str::lower(Str::random(8)).'.ehrbak';
        $path = $directory.'/'.$filename;
        $manifestPath = $path.'.manifest.json';
        $tempPath = tempnam(sys_get_temp_dir(), 'ehr-backup-');

        if (! is_string($tempPath)) {
            throw new RuntimeException('A temporary backup file could not be created.');
        }

        $handle = fopen($tempPath, 'wb');

        if ($handle === false) {
            @unlink($tempPath);
            throw new RuntimeException('The temporary backup file could not be opened.');
        }

        $tableCounts = [];
        $totalRows = 0;

        try {
            $this->writeEncryptedLine($handle, [
                'type' => 'header',
                'format' => self::FORMAT,
                'created_at' => now()->toIso8601String(),
                'database_driver' => DB::connection()->getDriverName(),
                'application' => (string) config('app.name'),
            ]);

            foreach ($this->backupTables() as $table) {
                $count = $this->writeTable($handle, $table);
                $tableCounts[$table] = $count;
                $totalRows += $count;
            }
        } catch (Throwable $exception) {
            fclose($handle);
            @unlink($tempPath);

            throw $exception;
        }

        fclose($handle);
        $hash = hash_file('sha256', $tempPath);

        if (! is_string($hash)) {
            @unlink($tempPath);
            throw new RuntimeException('The backup checksum could not be generated.');
        }

        $stream = fopen($tempPath, 'rb');

        if ($stream === false) {
            @unlink($tempPath);
            throw new RuntimeException('The encrypted database backup could not be opened for storage.');
        }

        if (! Storage::disk($disk)->put($path, $stream)) {
            fclose($stream);
            @unlink($tempPath);
            throw new RuntimeException('The encrypted database backup could not be stored.');
        }

        fclose($stream);
        @unlink($tempPath);

        $manifest = [
            'format' => self::FORMAT,
            'created_at' => now()->toIso8601String(),
            'backup_path' => $path,
            'sha256' => $hash,
            'row_count' => $totalRows,
            'table_counts' => $tableCounts,
        ];

        Storage::disk($disk)->put(
            $manifestPath,
            json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
        );

        return [
            'disk' => $disk,
            'path' => $path,
            'manifest_path' => $manifestPath,
            'hash' => $hash,
            'rows' => $totalRows,
            'tables' => $tableCounts,
        ];
    }

    /** @return array{valid: bool, rows: int, tables: array<string, int>, hash: string} */
    public function verify(string $path, ?string $disk = null): array
    {
        $disk ??= (string) config('security.backups.disk', 'local');
        $manifestPath = $path.'.manifest.json';

        if (! Storage::disk($disk)->exists($path) || ! Storage::disk($disk)->exists($manifestPath)) {
            throw new RuntimeException('The backup file or its manifest is missing.');
        }

        $manifest = json_decode(
            Storage::disk($disk)->get($manifestPath),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        if (! is_array($manifest)) {
            throw new RuntimeException('The backup manifest is invalid.');
        }

        $stream = Storage::disk($disk)->readStream($path);

        if ($stream === false) {
            throw new RuntimeException('The backup file could not be opened for verification.');
        }

        $hashContext = hash_init('sha256');
        hash_update_stream($hashContext, $stream);
        $hash = hash_final($hashContext);
        fclose($stream);

        $stream = Storage::disk($disk)->readStream($path);

        if ($stream === false) {
            throw new RuntimeException('The backup file could not be reopened for verification.');
        }

        $expectedTableCounts = $manifest['table_counts'] ?? null;

        if (! is_array($expectedTableCounts)) {
            fclose($stream);
            throw new RuntimeException('The backup manifest table counts are invalid.');
        }

        $tableCounts = array_fill_keys(array_keys($expectedTableCounts), 0);
        $totalRows = 0;
        $lineNumber = 0;

        while (($line = fgets($stream)) !== false) {
            $lineNumber++;
            $payload = $this->decryptLine($line);

            if ($lineNumber === 1) {
                if (($payload['format'] ?? null) !== self::FORMAT || ($payload['type'] ?? null) !== 'header') {
                    fclose($stream);
                    throw new RuntimeException('The backup header is invalid.');
                }

                continue;
            }

            $table = $payload['table'] ?? null;

            if (! is_string($table) || ! array_key_exists('record', $payload)) {
                fclose($stream);
                throw new RuntimeException('The backup contains a malformed record.');
            }

            $tableCounts[$table] = ($tableCounts[$table] ?? 0) + 1;
            $totalRows++;
        }

        fclose($stream);

        $valid = hash_equals((string) ($manifest['sha256'] ?? ''), $hash)
            && (int) ($manifest['row_count'] ?? -1) === $totalRows
            && $expectedTableCounts === $tableCounts;

        return [
            'valid' => $valid,
            'rows' => $totalRows,
            'tables' => $tableCounts,
            'hash' => $hash,
        ];
    }

    public function prune(?string $disk = null): int
    {
        $disk ??= (string) config('security.backups.disk', 'local');
        $directory = trim((string) config('security.backups.path', 'backups/database'), '/');
        $retentionDays = max(1, (int) config('security.backups.retention_days', 30));
        $cutoff = now()->subDays($retentionDays)->timestamp;
        $deleted = 0;

        foreach (Storage::disk($disk)->files($directory) as $file) {
            if (! str_ends_with($file, '.ehrbak')) {
                continue;
            }

            if (Storage::disk($disk)->lastModified($file) >= $cutoff) {
                continue;
            }

            Storage::disk($disk)->delete([$file, $file.'.manifest.json']);
            $deleted++;
        }

        return $deleted;
    }

    /** @return array<int, string> */
    private function backupTables(): array
    {
        $excluded = config('security.backups.excluded_tables', []);
        $tables = Schema::getTableListing(null, false);

        return collect($tables)
            ->filter(fn (mixed $table): bool => is_string($table) && ! in_array($table, $excluded, true))
            ->sort()
            ->values()
            ->all();
    }

    /** @param resource $handle */
    private function writeTable($handle, string $table): int
    {
        $columns = Schema::getColumnListing($table);
        $orderColumn = in_array('id', $columns, true) ? 'id' : ($columns[0] ?? null);

        if (! is_string($orderColumn)) {
            return 0;
        }

        $count = 0;
        $batchSize = max(10, (int) config('security.backups.batch_size', 250));

        DB::table($table)
            ->orderBy($orderColumn)
            ->chunk($batchSize, function ($rows) use ($handle, $table, &$count): void {
                foreach ($rows as $row) {
                    $this->writeEncryptedLine($handle, [
                        'table' => $table,
                        'record' => (array) $row,
                    ]);
                    $count++;
                }
            });

        return $count;
    }

    /** @param resource $handle */
    private function writeEncryptedLine($handle, array $payload): void
    {
        $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $line = Crypt::encryptString($json).PHP_EOL;

        if (fwrite($handle, $line) === false) {
            throw new RuntimeException('The encrypted backup could not be written.');
        }
    }

    /** @return array<string, mixed> */
    private function decryptLine(string $line): array
    {
        $json = Crypt::decryptString(trim($line));
        $payload = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

        if (! is_array($payload)) {
            throw new RuntimeException('An encrypted backup line could not be decoded.');
        }

        return $payload;
    }
}
