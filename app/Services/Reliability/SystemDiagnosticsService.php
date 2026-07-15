<?php

declare(strict_types=1);

namespace App\Services\Reliability;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

final class SystemDiagnosticsService
{
    /** @return array{passed: bool, checks: array<string, array{passed: bool, message: string}>} */
    public function run(): array
    {
        $checks = [
            'database' => $this->check(function (): void {
                DB::select('select 1 as diagnostic_check');
            }, 'Database connection is available.'),
            'cache' => $this->check(function (): void {
                $key = 'diagnostics:'.Str::ulid();
                Cache::put($key, 'ok', now()->addMinute());

                if (Cache::get($key) !== 'ok') {
                    throw new \RuntimeException('The cache value could not be read back.');
                }

                Cache::forget($key);
            }, 'Cache read and write checks passed.'),
            'private_storage' => $this->check(function (): void {
                $path = 'diagnostics/'.Str::ulid().'.txt';
                Storage::disk('local')->put($path, 'CloudEHR diagnostic check');

                if (! Storage::disk('local')->exists($path)) {
                    throw new \RuntimeException('The private diagnostic file was not stored.');
                }

                Storage::disk('local')->delete($path);
            }, 'Private storage read and write checks passed.'),
            'application_key' => $this->check(function (): void {
                if (blank(config('app.key'))) {
                    throw new \RuntimeException('APP_KEY is not configured.');
                }
            }, 'Application encryption key is configured.'),
        ];

        return [
            'passed' => collect($checks)->every(fn (array $check): bool => $check['passed']),
            'checks' => $checks,
        ];
    }

    /** @return array{passed: bool, message: string} */
    private function check(callable $callback, string $successMessage): array
    {
        try {
            $callback();

            return ['passed' => true, 'message' => $successMessage];
        } catch (Throwable $exception) {
            report($exception);

            return ['passed' => false, 'message' => $exception->getMessage()];
        }
    }
}
