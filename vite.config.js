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
                'resources/js/directory.js',
                'resources/js/kod-ocr.js',
                'resources/css/filament/app/theme.css',
                'resources/css/filament/hq/theme.css',
                'resources/css/filament/company/theme.css',
                'resources/css/filament/directory/theme.css',
            ],
            refresh: [...refreshPaths, 'app/Livewire/**', 'app/Filament/**', 'resources/**'],
        }),
    ],
});
