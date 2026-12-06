import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');
    const appUrl = new URL(env.APP_URL || 'http://localhost:8000');
    const appPort = env.APP_PORT || '8000';

    return {
        plugins: [
            laravel({
                input: [
                    'resources/css/app.css',
                    'resources/js/app.js',
                ],
                refresh: true,
                fonts: [
                    bunny('Instrument Sans', {
                        weights: [400, 500, 600],
                    }),
                ],
            }),
            tailwindcss(),
        ],
        server: {
            watch: {
                ignored: ['**/storage/framework/views/**'],
            },
            host: '0.0.0.0',
            port: Number(env.VITE_PORT || 5174),
            strictPort: true,
            hmr: {
                host: appUrl.hostname,
            },
            cors: {
                origin: [
                    `http://localhost:${appPort}`,
                    `http://127.0.0.1:${appPort}`,
                    appUrl.origin,
                ],
            },
        },
    };
});