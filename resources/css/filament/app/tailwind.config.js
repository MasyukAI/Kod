import preset from '../../../../vendor/filament/filament/tailwind.config.preset';
import rootConfig from '../../../../tailwind.config.js';

export default {
    presets: [preset],
    plugins: [require('flowbite/plugin')],
    theme: {
        extend: {
            dropShadow: {
                'soft-dark': '2px 2px 4px rgba(0,0,0,0.25)', // More subtle for light mode
                'soft-light': '4px 4px 6px rgba(255,255,255,0.2)', // Keep for dark mode
            },
        },
    },
    content: [
        './resources/views/**/*.blade.php',
        './node_modules/flowbite/**/*.js',
        './vendor/filament/**/*.blade.php',
        './vendor/jaocero/radio-deck/resources/views/**/*.blade.php',
        './vendor/codewithdennis/filament-simple-alert/resources/**/*.blade.php',
        './vendor/awcodes/filament-tiptap-editor/resources/**/*.blade.php',
        './vendor/guava/filament-knowledge-base/resources/**/*.blade.php',
        './vendor/guava/filament-knowledge-base/src/**/*.php',
    ]
};
