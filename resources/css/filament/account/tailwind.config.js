import preset from '../../../../vendor/filament/filament/tailwind.config.preset';

export default {
    presets: [preset],
    plugins: [require('flowbite/plugin')],
    content: [
        './app/Filament/Account/**/*.php',
        './app/Models/**/*.php',
        './resources/views/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
        './vendor/codewithdennis/filament-simple-alert/resources/**/*.blade.php',
        './node_modules/flowbite/**/*.js',
    ],
};
