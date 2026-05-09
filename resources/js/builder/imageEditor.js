/**
 * Image editor configuration and handlers
 */
import { uploadAsset } from './assetManager';

/**
 * Handle image editor apply action
 * @param {Object} imageEditor TUI image editor instance
 * @param {Object} editor GrapesJS editor instance
 * @param {Object} config Builder configuration
 */
export async function handleImageEditorApply(imageEditor, editor, config) {
    try {
        // Get the edited image as a blob
        const dataURL = imageEditor.toDataURL();

        // Convert data URL to Blob
        const blob = await fetch(dataURL).then((res) => res.blob());

        const filename = 'builder-image.png';
        const file = new File([blob], filename, { type: 'image/png' });
        const uploadedUrl = await uploadAsset(file, config);

        if (uploadedUrl) {
            await updateEditorImage(editor, imageEditor, uploadedUrl, filename);
        }
    } catch (error) {
        console.error('Error uploading edited image:', error);
        alert('Error uploading edited image: ' + error.message);
    }
}

/**
 * Update editor with uploaded image
 * @param {Object} editor GrapesJS editor instance
 * @param {Object} imageEditor TUI image editor instance
 * @param {string} uploadedUrl Uploaded image URL
 * @param {string} filename File name
 */
async function updateEditorImage(editor, imageEditor, uploadedUrl, filename) {
    const selected = editor.getSelected();
    if (selected && selected.get('type') === 'image') {
        selected.set('src', uploadedUrl);

        // Get image dimensions
        let width = 0;
        let height = 0;

        try {
            if (imageEditor.getCanvasWidth && typeof imageEditor.getCanvasWidth === 'function') {
                width = imageEditor.getCanvasWidth();
                height = imageEditor.getCanvasHeight();
            } else if (imageEditor.imageManager && imageEditor.imageManager._canvas) {
                const canvas = imageEditor.imageManager._canvas;
                width = canvas.width;
                height = canvas.height;
            }
        } catch (e) {
            console.warn('Could not get image dimensions:', e);
        }

        editor.AssetManager.add({
            src: uploadedUrl,
            name: filename,
            type: 'image',
            width: width || selected.get('width'),
            height: height || selected.get('height'),
        });
    }
}

/**
 * TUI Image Editor configuration
 */
export const imageEditorConfig = {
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
};
