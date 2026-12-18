import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY;
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

if (pusherKey) {
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: pusherKey,
        cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
        forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
        authEndpoint: '/broadcasting/auth',
        auth: {
            headers: csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {},
        },
    });

    // Inline Alpine components can subscribe even when this module finishes
    // loading after Alpine has initialized.
    window.dispatchEvent(new Event('echo:ready'));
} else {
    console.error('Pusher is not configured: VITE_PUSHER_APP_KEY is missing.');
}

console.log('✅ Echo initialized successfully!');
