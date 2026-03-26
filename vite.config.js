import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import fs from 'fs';
import os from 'os';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
        vue(),
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
    server: {
        host: 'bespokebusinesssolutions.test',
        https: {
            key:  fs.readFileSync(`${os.homedir()}/.config/valet/Certificates/bespokebusinesssolutions.test.key`),
            cert: fs.readFileSync(`${os.homedir()}/.config/valet/Certificates/bespokebusinesssolutions.test.crt`),
        },
        hmr: {
            host: 'bespokebusinesssolutions.test',
        },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
