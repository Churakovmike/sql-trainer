import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue'

export default defineConfig({
    resolve: {
        alias: {
            '@': '/resources/js/',
        }
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/tasks/task-editor.css',
                'resources/js/app.js',
                'resources/js/tasks/index.js'
            ],
            refresh: true,
        }),
        vue(),
    ],
    server: {
        hmr: {
            host: 'localhost',
            watch: {
                usePolling: true,
            },
        },
    },
});
