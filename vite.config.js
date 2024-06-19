import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.js', 'resources/css/filament/account/theme.css'],
            refresh: [...refreshPaths, 'app/Livewire/**', 'app/Filament/**'],
        }),
    ],
});
