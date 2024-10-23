import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/kod.js',
                'resources/js/app.js',
                'resources/js/hub.js',
                'resources/js/deep.js',
                'resources/css/filament/admin/theme.css',
                'resources/css/filament/app/theme.css',
                'resources/css/filament/hq/theme.css',
            ],
            refresh: [...refreshPaths, 'app/Livewire/**', 'app/Filament/**'],
        }),
    ],
});
