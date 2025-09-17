import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // Explicitly include all scripts referenced via @vite in Blade
                'resources/js/login.js',
                'resources/js/Auth/forgot-password.js',
                'resources/js/Api/address.js',
                'resources/js/quantity.js',
                'resources/js/comment.js',
                'resources/js/cart.js',
                'resources/js/inactivity.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
