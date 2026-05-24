import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

function initEcho() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const wsHost = import.meta.env.VITE_REVERB_HOST === 'localhost'
        ? '127.0.0.1'
        : (import.meta.env.VITE_REVERB_HOST ?? '127.0.0.1');

    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: import.meta.env.VITE_REVERB_APP_KEY,
        wsHost,
        wsPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
        wssPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
        forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
        enabledTransports: ['ws', 'wss'],
        authEndpoint: '/broadcasting/auth',
        auth: {
            withCredentials: true,
            headers: {
                'X-CSRF-TOKEN': csrfToken,
            },
        },
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initEcho);
} else {
    initEcho();
}
