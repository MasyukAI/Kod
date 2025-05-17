import preset from '../../../../vendor/filament/filament/tailwind.config.preset';

export default {
    presets: [preset],
    plugins: [require('flowbite/plugin')],
    theme: {
        extend: {
            colors: {
                'kod-bg-dark': '#002921',
                'kod-bg': '#d8f3dc',
                'kod-dark' : '#b8ff00',
                'kod' : '#008000',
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
    ],
};
