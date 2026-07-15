<?php

declare(strict_types=1);

use App\Services\Reliability\SystemDiagnosticsService;
use App\Services\Security\SecureDatabaseBackupService;
use App\Services\Security\SecurityMaintenanceService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function (): void {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('ehr:backup-database {--disk= : Filesystem disk used for the encrypted backup} {--verify : Verify the backup immediately after creation}', function (SecureDatabaseBackupService $backups): int {
    $disk = filled($this->option('disk')) ? (string) $this->option('disk') : null;
    $result = $backups->create($disk);

    $this->info('Encrypted database backup created successfully.');
    $this->line('Disk: '.$result['disk']);
    $this->line('Path: '.$result['path']);
    $this->line('Rows: '.$result['rows']);
    $this->line('SHA-256: '.$result['hash']);

    if ($this->option('verify')) {
        $verification = $backups->verify($result['path'], $result['disk']);

        if (! $verification['valid']) {
            $this->error('Backup verification failed.');

            return Command::FAILURE;
        }

        $this->info('Backup verification passed.');
    }

    return Command::SUCCESS;
})->purpose('Create an encrypted, integrity-verifiable CloudEHR database backup');

Artisan::command('ehr:prune-security-data', function (SecurityMaintenanceService $maintenance, SecureDatabaseBackupService $backups): int {
    $result = $maintenance->prune($backups);

    $this->info('Security maintenance completed.');
    $this->line('Expired backups removed: '.$result['backups']);
    $this->line('Expired password-reset tokens removed: '.$result['password_tokens']);
    $this->line('Expired sessions removed: '.$result['sessions']);

    return Command::SUCCESS;
})->purpose('Prune expired encrypted backups, reset tokens and sessions');

Artisan::command('ehr:system-diagnostics {--json : Return the diagnostic result as JSON}', function (SystemDiagnosticsService $diagnostics): int {
    $result = $diagnostics->run();

    if ($this->option('json')) {
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $result['passed'] ? Command::SUCCESS : Command::FAILURE;
    }

    $this->info('CloudEHR system diagnostics');

    foreach ($result['checks'] as $name => $check) {
        $label = $check['passed'] ? 'PASS' : 'FAIL';
        $this->line(sprintf('[%s] %s: %s', $label, str_replace('_', ' ', ucfirst($name)), $check['message']));
    }

    if (! $result['passed']) {
        $this->error('One or more system diagnostic checks failed.');

        return Command::FAILURE;
    }

    $this->info('All system diagnostic checks passed.');

    return Command::SUCCESS;
})->purpose('Check database, cache, private storage and application-key readiness');

Schedule::command('ehr:prune-security-data')
    ->dailyAt('02:30')
    ->withoutOverlapping();

Schedule::command('ehr:system-diagnostics')
    ->hourly()
    ->withoutOverlapping();
