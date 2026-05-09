/**
 * GrapesJS plugins configuration
 */

/**
 * List of plugins to load
 */
export const plugins = [
    'grapesjs-preset-webpage',
    'grapesjs-plugin-ckeditor',
    'gjs-blocks-basic',
    'grapesjs-tui-image-editor',
    'grapesjs-tailwind',
    'grapesjs-plugin-forms',
    'grapesjs-parser-postcss',
    'grapesjs-preset-newsletter',
    'grapesjs-blocks-flexbox',
    'grapesjs-navbar',
    'grapesjs-style-bg',
    'grapesjs-tabs',
    'grapesjs-typed',
    'grapesjs-code-editor',
    'grapesjs-tooltip',
    'grapesjs-style-gradient',
    'grapesjs-style-filter',
    'grapesjs-touch',
    'grapesjs-component-countdown',
];

/**
 * Plugin options configuration
 */
export const pluginsOpts = {
    'grapesjs-plugin-ckeditor': {
        options: {
            versionCheck: false,
        },
    },
    'grapesjs-tui-image-editor': {
        config: {
            includeUI: {
                initMenu: 'filter',
                menuBarPosition: 'bottom',
                usageStatistics: false,
            },
            cssMaxWidth: 900,
            cssMaxHeight: 700,
            selectionStyle: {
                cornerSize: 20,
                rotatingPointOffset: 70,
            },
        },
    },
};

/**
 * Style manager configuration
 */
export const styleManagerConfig = {
    sectors: [
        {
            id: 'extra',
            name: 'Extra',
            properties: [{ extend: 'filter' }, { extend: 'filter', property: 'backdrop-filter' }],
        },
    ],
};
