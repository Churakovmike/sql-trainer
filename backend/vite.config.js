import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue'

const prefix = `monaco-editor/esm/vs`;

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
                'resources/css/profile/index.css',
                'resources/js/app.js',
                'resources/js/tasks/index.js',
                'resources/js/editor/editor.js',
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
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    jsonWorker: [`${prefix}/language/json/json.worker`],
                    cssWorker: [`${prefix}/language/css/css.worker`],
                    htmlWorker: [`${prefix}/language/html/html.worker`],
                    tsWorker: [`${prefix}/language/typescript/ts.worker`],
                    editorWorker: [`${prefix}/editor/editor.worker`],
                },
            },
        },
    },
});
