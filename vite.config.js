import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
          input:
 [
'resources/css/app.css',
'resources/css/auth/login.css',
'resources/css/dashboard.css',
'resources/css/loan.css',
'resources/css/admin.css',
'resources/css/collector.css',
'resources/js/app.js',
],
            refresh: true,
        }),
    ],
});