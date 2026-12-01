import fs from 'node:fs';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

const inputs = ['resources/css/app.css', 'resources/js/app.js'];

if (fs.existsSync('vendor/filament/filament/resources/css/theme.css')) {
    inputs.push('resources/css/filament/admin/theme.css');
}

export default defineConfig({
    plugins: [
        laravel({
            input: inputs,
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
