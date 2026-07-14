<?php

declare(strict_types=1);

namespace App\Services\Security;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class SecurityMaintenanceService
{
    /** @return array{backups: int, password_tokens: int, sessions: int} */
    public function prune(SecureDatabaseBackupService $backups): array
    {
        $passwordTokens = 0;
        $sessions = 0;

        if (Schema::hasTable('password_reset_tokens')) {
            $passwordTokens = DB::table('password_reset_tokens')
                ->where('created_at', '<', now()->subHours(2))
                ->delete();
        }

        if (Schema::hasTable('sessions')) {
            $sessions = DB::table('sessions')
                ->where('last_activity', '<', now()->subMinutes((int) config('session.lifetime', 30))->timestamp)
                ->delete();
        }

        return [
            'backups' => $backups->prune(),
            'password_tokens' => $passwordTokens,
            'sessions' => $sessions,
        ];
    }
}
