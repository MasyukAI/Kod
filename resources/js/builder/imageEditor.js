/**
 * Image editor configuration and handlers
 */
import { getCsrfToken } from './utils';

/**
 * Handle image editor apply action
 * @param {Object} imageEditor TUI image editor instance
 * @param {Object} editor GrapesJS editor instance
 * @param {Object} config Builder configuration
 */
export async function handleImageEditorApply(imageEditor, editor, config) {
  console.log('TUI Image Editor onApply triggered');
  
  try {
    // Get the edited image as a blob
    const dataURL = imageEditor.toDataURL();
    console.log('Got image data URL, length:', dataURL.length);
    
    // Convert data URL to Blob
    const blob = await fetch(dataURL).then(res => res.blob());
    console.log('Converted to blob:', blob.size, 'bytes');
    
    const ext = 'png';
    const mime = 'image/png';
    
    // Request upload configuration
    const pre = await fetch(config.presignUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
      body: JSON.stringify({ mime, ext }),
    }).then(r => {
      if (!r.ok) throw new Error(`Presign failed with status: ${r.status}`);
      return r.json();
    });
    
    console.log('Upload configuration received for edited image');
    
    // Generate a unique filename
    const datePart = new Date().toISOString().slice(0, 7); // Gets YYYY-MM
    const randomId = Math.random().toString(36).substring(2, 7); // 5 char random string
    const filename = `actions/${config.actionId}/${datePart}-${randomId}.${ext}`;
    let uploadSuccessful = false;
    let uploadedUrl = null;
    
    if (pre.storage === 'cloud') {
      const formData = new FormData();
      Object.entries(pre.fields).forEach(([k, v]) => {
        formData.append(k, v);
      });
      formData.append('file', blob, filename);

      // Direct cloud upload
      const response = await fetch(pre.url, {
        method: 'POST',
        body: formData,
        mode: pre.cors_enabled ? 'cors' : 'no-cors'
      });

      if (pre.cors_enabled && !response.ok && response.status !== 201) {
        throw new Error(`Cloud upload failed: ${response.status}`);
      }

      uploadSuccessful = true;
      uploadedUrl = pre.public;
    } else {
      // Local storage
      const formData = new FormData();
      formData.append('file', blob, filename);
      formData.append('filename', pre.fields.filename);
      formData.append('_token', pre.fields._token);
      
      const response = await fetch(pre.url, {
        method: 'POST',
        body: formData
      });
      
      if (!response.ok) {
        throw new Error(`Local upload failed: ${response.status}`);
      }
      
      const result = await response.json();
      uploadSuccessful = true;
      uploadedUrl = result.url || pre.public;
    }
    
    if (uploadSuccessful && uploadedUrl) {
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
  console.log('Setting edited image src to:', uploadedUrl);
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
      height: height || selected.get('height')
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
      rotatingPointOffset: 70
    },
  }
};