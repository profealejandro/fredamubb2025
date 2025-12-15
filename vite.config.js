import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/css/bootstrap.min.css',
                'resources/css/sign-in.css',
                'resources/css/sign-in-internos.css',
            ],
            refresh: true,
        }),
    ],
    
});
