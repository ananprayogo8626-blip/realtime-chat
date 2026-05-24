<?php

namespace App\Http\Controllers\Auth;

use App\Events\UserPresenceUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Support\SafeBroadcast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Broadcast status online saat login
        auth()->user()->update([
            'status'       => 'online',
            'last_seen_at' => now(),
        ]);
        SafeBroadcast::send(new UserPresenceUpdated(auth()->user(), 'online'));

        return redirect()->intended(route('chat.index', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Set user status to offline before logout
        if (auth()->check()) {
            auth()->user()->update([
                'status'       => 'offline',
                'last_seen_at' => now(),
            ]);
            SafeBroadcast::send(new UserPresenceUpdated(auth()->user(), 'offline'));
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}