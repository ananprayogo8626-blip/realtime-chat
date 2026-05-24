<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

class SafeBroadcast
{
    public static function send(object $event, bool $toOthers = false): void
    {
        try {
            $pending = broadcast($event);

            if ($toOthers) {
                $pending->toOthers();
            }

            // Broadcast sebenarnya dijalankan saat PendingBroadcast di-destruct.
            // unset() di dalam try agar error Reverb tertangkap, tidak jadi 500.
            unset($pending);
        } catch (\Throwable $e) {
            Log::warning('Broadcast gagal. Jalankan: php artisan reverb:start', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
