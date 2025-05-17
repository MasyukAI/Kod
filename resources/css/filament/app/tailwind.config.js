import preset from '../../../../vendor/filament/filament/tailwind.config.preset';
import rootConfig from '../../../../tailwind.config.js';

export default {
    presets: [preset],
    plugins: [require('flowbite/plugin')],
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
