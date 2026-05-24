<?php

namespace App\Http\Middleware;

use App\Events\UserPresenceUpdated;
use App\Support\SafeBroadcast;
use Closure;
use Illuminate\Http\Request;

class UpdateUserPresence
{
    public function handle(Request $request, Closure $next) {
        if (auth()->check()) {
            $user = auth()->user();
            $wasOffline = $user->status !== 'online';

            $user->update([
                'status'       => 'online',
                'last_seen_at' => now(),
            ]);

            if ($wasOffline) {
                SafeBroadcast::send(new UserPresenceUpdated($user->fresh(), 'online'));
            }
        }
        return $next($request);
    }
}