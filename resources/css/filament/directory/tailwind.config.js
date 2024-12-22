import preset from '../../../../vendor/filament/filament/tailwind.config.preset';

export default {
    presets: [preset],
    content: [
        './app/Filament/Directory/**/*KodCreatedNotification.php',
        './resources/views/filament/directory/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],
};
