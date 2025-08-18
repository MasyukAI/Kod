import preset from '../../../../vendor/filament/filament/tailwind.config.preset';

export default {
    presets: [preset],
    plugins: [require('flowbite/plugin')],
    // In Tailwind 4, content is managed via @source directives in CSS files
};
