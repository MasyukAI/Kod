import preset from '../../../../vendor/filament/filament/tailwind.config.preset';

export default {
    presets: [preset],
    plugins: [require('flowbite/plugin')],
    content: [
        './app/Filament/App/**/*KodCreatedNotification.php',
        './app/Models/**/*KodCreatedNotification.php',
        './resources/views/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
        './vendor/codewithdennis/filament-simple-alert/resources/**/*.blade.php',
        './node_modules/flowbite/**/*.js',
    ],
};
