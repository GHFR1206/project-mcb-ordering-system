import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        host: '0.0.0.0',
        hmr: {
            host: '127.0.0.1', // Ini kuncinya agar browser laptop bisa baca
        },
        port: 5173,
        watch: {
            usePolling: true,
        },
    },
});
