/**
 * Asset manager configuration and handlers
 */
import { getCsrfToken } from './utils';

/**
 * Handle file upload
 * @param {Event} e Upload event
 * @param {Object} editor GrapesJS editor instance
 * @param {Object} config Builder configuration
 */
export async function handleFileUpload(e, editor, config) {
    const files = e.dataTransfer ? e.dataTransfer.files : e.target.files;

    if (!files || files.length === 0) {
        console.error('No files to upload');
        return;
    }

    // Get asset manager instance
    const am = editor.Assets || editor.AssetManager;
    if (!am) {
        console.error('AssetManager not available');
        return;
    }

    // Trigger upload start event
    triggerEvent(am, editor, 'upload:start', 'asset:upload:start');

    const assets = [];

    try {
        for (const file of files) {
            const uploadedUrl = await uploadAsset(file, config);
            if (uploadedUrl) {
                assets.push({ src: uploadedUrl });
            }
        }

        if (am.add) {
            am.add(assets);
        } else if (editor.AssetManager && editor.AssetManager.add) {
            editor.AssetManager.add(assets);
        }

        // Trigger completion event
        triggerEvent(am, editor, 'upload:complete', 'asset:upload:complete', assets);
    } catch (error) {
        console.error('Upload error:', error);

        triggerEvent(am, editor, 'upload:error', 'asset:upload:error', { error: error.message });
        alert('Upload failed: ' + error.message);
    }
}

/**
 * Upload a single file
 * @param {File} file File to upload
 * @param {Object} config Builder configuration
 * @returns {Promise<string|null>} Uploaded file URL or null if failed
 */
export async function uploadAsset(file, config) {
    const uploadUrl = config.uploadUrl;

    if (!uploadUrl) {
        throw new Error('Upload URL is not configured.');
    }

    const formData = new FormData();
    formData.append('file', file, file.name);

    const response = await fetch(uploadUrl, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': getCsrfToken(),
            Accept: 'application/json',
        },
        body: formData,
    });

    const result = await response.json().catch(() => null);

    if (!response.ok || !result?.url) {
        const validationErrors = result?.errors ? Object.values(result.errors).flat() : [];

        const errorMessage =
            validationErrors[0] || result?.message || result?.error || `Upload failed with status: ${response.status}`;

        throw new Error(errorMessage);
    }

    return result.url;
}

/**
 * Custom fetch implementation for asset manager
 * @param {string} url URL to fetch
 * @param {Object} opts Fetch options
 * @returns {Promise<Response>} Fetch response
 */
export async function customFetch(url, opts = {}) {
    try {
        const res = await fetch(url, opts);
        if (!res.ok) throw new Error(`Fetch failed with status: ${res.status}`);
        return res;
    } catch (error) {
        console.error('customFetch error:', error);
        throw error;
    }
}

/**
 * Trigger an event on asset manager or editor
 * @param {Object} am Asset manager instance
 * @param {Object} editor Editor instance
 * @param {string} amEvent Asset manager event name
 * @param {string} editorEvent Editor event name
 * @param {*} data Event data
 */
function triggerEvent(am, editor, amEvent, editorEvent, data = null) {
    if (typeof am.trigger === 'function') {
        am.trigger(amEvent, data);
    } else if (editor.trigger) {
        editor.trigger(editorEvent, data);
    }
}
