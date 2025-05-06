import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';
import { viteObfuscateFile } from 'vite-plugin-obfuscator';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/kod.js',
                'resources/js/app.js',
                'resources/js/hub.js',
                'resources/js/deep.js',
                'resources/js/directory.js',
                'resources/js/web.js',
                'resources/js/builder.js',
                'resources/css/filament/app/theme.css',
                'resources/css/filament/hq/theme.css',
                'resources/css/filament/company/theme.css',
                'resources/css/filament/directory/theme.css',
            ],
            refresh: [...refreshPaths, 'app/Livewire/**', 'app/Filament/**', 'resources/**'],
        }),
        viteObfuscateFile({
            compact: true,
            controlFlowFlattening: true,
            deadCodeInjection: true,
            renameGlobals: true,
            stringArray: true,
            stringArrayRotate: true,
            stringArrayShuffle: true
        })
    ],
});
