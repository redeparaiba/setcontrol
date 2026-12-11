import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

const inDocker = process.env.VITE_DOCKER === 'true';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: inDocker
        ? {
            host: '0.0.0.0',
            port: 5173,
            strictPort: true,
            hmr: {
                host: 'localhost',
                port: 5173,
            },
            watch: {
                usePolling: true,
                interval: 1000,
            },
        }
        : undefined,
});
