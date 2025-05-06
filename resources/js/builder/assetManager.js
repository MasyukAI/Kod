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
  console.log('uploadFile triggered', e);
  console.log('Current timestamp:', new Date().toISOString());
  
  const files = e.dataTransfer ? e.dataTransfer.files : e.target.files;
  
  if (!files || files.length === 0) {
    console.error('No files to upload');
    return;
  }
  
  console.log('Files detected:', files.length, 'files');
  for (let i = 0; i < files.length; i++) {
    console.log(`File ${i+1}:`, files[i].name, files[i].type, files[i].size + ' bytes');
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
      const uploadedUrl = await uploadFile(file, config);
      if (uploadedUrl) {
        assets.push({ src: uploadedUrl });
      }
    }
    
    // Add assets to editor
    console.log('Adding assets to editor:', assets);
    if (am.add) {
      am.add(assets);
    } else if (editor.AssetManager && editor.AssetManager.add) {
      editor.AssetManager.add(assets);
    }
    
    // Trigger completion event
    triggerEvent(am, editor, 'upload:complete', 'asset:upload:complete', assets);
    
  } catch (error) {
    console.error('Upload error:', error);
    console.error('Error stack:', error.stack);
    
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
async function uploadFile(file, config) {
  console.log('Processing file:', file.name, file.type);
  
  // Request presigned URL or local upload path
  console.log('Requesting upload URL for:', file.name);
  const presignRes = await requestUploadConfig(file, config);
  console.log('Upload configuration received:', presignRes);
  
  let uploadSuccessful = false;
  
  // Handle upload based on storage type
  if (presignRes.storage === 'cloud' && presignRes.direct_upload) {
    uploadSuccessful = await handleCloudUpload(file, presignRes);
  }
  
  // If direct upload failed or not available, try proxy upload
  if (presignRes.storage === 'cloud' && !uploadSuccessful) {
    uploadSuccessful = await handleProxyUpload(file, presignRes, config);
  } else if (presignRes.storage === 'local') {
    uploadSuccessful = await handleLocalUpload(file, presignRes);
  } else if (!uploadSuccessful) {
    throw new Error('Unknown storage configuration received');
  }
  
  return uploadSuccessful ? presignRes.public : null;
}

/**
 * Request upload configuration
 * @param {File} file File to upload
 * @param {Object} config Builder configuration
 * @returns {Promise<Object>} Upload configuration
 */
async function requestUploadConfig(file, config) {
  const response = await fetch(config.presignUrl, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': getCsrfToken(),
    },
    body: JSON.stringify({
      mime: file.type,
      ext: file.name.split('.').pop(),
    }),
  });
  
  if (!response.ok) {
    console.error(`Presign failed with status: ${response.status}`, response.statusText);
    throw new Error(`Presign failed with status: ${response.status}`);
  }
  
  return response.json();
}

/**
 * Handle cloud storage upload
 * @param {File} file File to upload
 * @param {Object} config Upload configuration
 * @returns {Promise<boolean>} Upload success status
 */
async function handleCloudUpload(file, config) {
  try {
    console.log('Using cloud storage (S3/R2)');
    
    // Build the form data for S3
    const formData = new FormData();
    Object.entries(config.fields).forEach(([k, v]) => {
      console.log('Adding form field:', k);
      formData.append(k, v);
    });
    formData.append('file', file);
    
    // Determine if we need to use no-cors mode
    const useNoCors = config.origin && !config.cors_enabled;
    
    // Upload directly to S3/R2
    console.log('Uploading directly to cloud storage:', config.url);
    const response = await fetch(config.url, { 
      method: 'POST', 
      body: formData,
      mode: useNoCors ? 'no-cors' : 'cors'
    });
    
    // Handle response
    return useNoCors || response.ok || response.status === 201;
  } catch (error) {
    console.warn('Cloud upload error:', error);
    return false;
  }
}

/**
 * Handle proxy upload for cloud storage
 * @param {File} file File to upload
 * @param {Object} config Upload configuration
 * @param {Object} builderConfig Builder configuration
 * @returns {Promise<boolean>} Upload success status
 */
async function handleProxyUpload(file, config, builderConfig) {
  try {
    console.log('Using proxy upload for cloud storage');
    const formData = new FormData();
    formData.append('file', file);
    formData.append('s3_url', config.url);
    formData.append('s3_fields', JSON.stringify(config.fields));
    formData.append('public_url', config.public);
    
    const response = await fetch(builderConfig.proxyUploadUrl, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': getCsrfToken(),
      },
      body: formData
    });
    
    if (!response.ok) {
      throw new Error(`Proxy upload failed: ${response.status}`);
    }
    
    await response.json();
    console.log('Proxy upload successful!');
    return true;
  } catch (error) {
    console.error('Proxy upload error:', error);
    return false;
  }
}

/**
 * Handle local storage upload
 * @param {File} file File to upload
 * @param {Object} config Upload configuration
 * @returns {Promise<boolean>} Upload success status
 */
async function handleLocalUpload(file, config) {
  try {
    console.log('Using local storage');
    
    const formData = new FormData();
    formData.append('file', file);
    formData.append('filename', config.fields.filename);
    formData.append('_token', config.fields._token);
    
    console.log('Uploading to local storage:', config.url);
    const response = await fetch(config.url, {
      method: 'POST',
      body: formData
    });
    
    if (!response.ok) {
      throw new Error(`Local upload failed: ${response.status}`);
    }
    
    await response.json();
    console.log('Local upload successful!');
    return true;
  } catch (error) {
    console.error('Local upload error:', error);
    return false;
  }
}

/**
 * Custom fetch implementation for asset manager
 * @param {string} url URL to fetch
 * @param {Object} opts Fetch options
 * @returns {Promise<Response>} Fetch response
 */
export async function customFetch(url, opts = {}) {
  console.log('customFetch called for:', url);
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