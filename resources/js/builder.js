import '../css/builder.css';
import grapesjs from 'grapesjs';
import { getConfig, setPageTitle } from './builder/config';
import { escapeName } from './builder/utils';
import { plugins, pluginsOpts, styleManagerConfig } from './builder/plugins';
import { handleFileUpload, customFetch } from './builder/assetManager';
import { handleImageEditorApply, imageEditorConfig } from './builder/imageEditor';
import { registerCommands, registerPanels } from './builder/commands';
import { loadProjectData } from './builder/dataLoader';

document.addEventListener('DOMContentLoaded', () => {
    // Get configuration
    const config = getConfig();

    // Set page title
    setPageTitle(config);

    // Initialize editor
    const editor = grapesjs.init({
        container: '#gjs',
        fromElement: false,
        storageManager: false,
        height: '100vh',
        allowScripts: false,
        selectorManager: { escapeName },
        plugins,
        pluginsOpts: {
            ...pluginsOpts,
            'grapesjs-tui-image-editor': {
                ...imageEditorConfig,
                onApply: (imageEditor, im) => handleImageEditorApply(imageEditor, editor, config),
            },
        },
        styleManager: styleManagerConfig,
        assetManager: {
            upload: true,
            uploadFile: (e) => handleFileUpload(e, editor, config),
            customFetch,
        },
    });

    // Register commands and panels
    registerCommands(editor, config);
    registerPanels(editor);

    // Load project data
    loadProjectData(editor, config);
});
