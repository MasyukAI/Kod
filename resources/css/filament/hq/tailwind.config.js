import preset from '../../../../vendor/filament/filament/tailwind.config.preset'

export default {
    presets: [preset],
    content: [
        './app/Filament/Hq/**/*.php',
        './resources/views/filament/hq/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],
}
