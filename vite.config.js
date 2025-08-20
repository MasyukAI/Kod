import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
// Temporarily removing obfuscator as it may conflict with Tailwind 4
// import { viteObfuscateFile } from 'vite-plugin-obfuscator';

export default defineConfig({
    plugins: [
        tailwindcss(),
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
            refresh: ['app/Livewire/**', 'app/Filament/**', 'app/Tables/**', 'resources/**'],
        }),
        // Re-enable after confirming Tailwind 4 works properly
        // viteObfuscateFile({
        //     compact: true,
        //     controlFlowFlattening: true,
        //     deadCodeInjection: true,
        //     renameGlobals: true,
        //     stringArray: true,
        //     stringArrayRotate: true,
        //     stringArrayShuffle: true
        // })
    ],
});
