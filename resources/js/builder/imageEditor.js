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
    const filename = `edited-${Date.now()}.${ext}`;
    let uploadSuccessful = false;
    let uploadedUrl = null;
    
    if (pre.storage === 'cloud') {
      uploadSuccessful = await handleCloudUpload(pre, blob, filename, config);
      uploadedUrl = pre.public;
    } else {
      const result = await handleLocalUpload(pre, blob, filename);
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
 * Handle cloud storage upload
 * @param {Object} pre Upload configuration
 * @param {Blob} blob Image blob
 * @param {string} filename File name
 * @param {Object} config Builder configuration
 * @returns {Promise<boolean>} Upload success status
 */
async function handleCloudUpload(pre, blob, filename, config) {
  try {
    console.log('Using proxy upload for cloud');
    const formData = new FormData();
    formData.append('file', blob, filename);
    formData.append('s3_url', pre.url);
    formData.append('s3_fields', JSON.stringify(pre.fields));
    formData.append('public_url', pre.public);
    
    const proxyResponse = await fetch(config.proxyUploadUrl, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': getCsrfToken(),
      },
      body: formData
    });
    
    if (!proxyResponse.ok) {
      throw new Error(`Proxy upload failed: ${proxyResponse.status}`);
    }
    
    await proxyResponse.json();
    console.log('Proxy upload successful for edited image!');
    return true;
  } catch (proxyError) {
    console.error('Proxy upload error:', proxyError);
    return false;
  }
}

/**
 * Handle local storage upload
 * @param {Object} pre Upload configuration
 * @param {Blob} blob Image blob
 * @param {string} filename File name
 * @returns {Promise<Object>} Upload result
 */
async function handleLocalUpload(pre, blob, filename) {
  console.log('Using local storage for edited image');
  
  const formData = new FormData();
  formData.append('file', blob, filename);
  formData.append('filename', pre.fields.filename);
  formData.append('_token', pre.fields._token);
  
  console.log('Uploading edited image to local storage:', pre.url);
  const response = await fetch(pre.url, {
    method: 'POST',
    body: formData
  });
  
  if (!response.ok) {
    throw new Error(`Local upload failed: ${response.status}`);
  }
  
  const result = await response.json();
  console.log('Local upload successful for edited image:', result);
  return result;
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