import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',
                'resources/js/kod.js',
                'resources/js/hub.js',
                'resources/css/filament/admin/theme.css',
                'resources/css/filament/app/theme.css',
            ],
            refresh: [...refreshPaths, 'app/Livewire/**', 'app/Filament/**'],
        }),
    ],
});
