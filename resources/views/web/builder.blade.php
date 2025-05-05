@extends('layouts.builder')

@section('content')
  {{-- mount point for the full editor UI --}}
  <div id="gjs"></div>

  {{-- optional “Save” button --}}
  {{-- <button id="btn-save" style="position:absolute; top:1rem; right:1rem; z-index:9999">
    Save
  </button> --}}
@endsection

@push('scripts')
    <script>
        const presignUrl = @json($presignUrl);

        const pageTitle = @json($pageTitle);

        const projectData = @json($projectData);

        const actionUrl = @json($actionUrl);

        const escapeName = (name) => `${name}`.trim().replace(/([^a-z0-9\w-:/]+)/gi, '-');

        document.title = pageTitle;

        const editor = grapesjs.init({
              container: '#gjs',
              fromElement: false,
              storageManager: false,
              height: '100vh',
              selectorManager: { escapeName },
              // commands: {
              //   defaults: [
              //     window['grapesjs-code-editor'].codeCommand,
              //   ],
              // },
              // panels: window['grapesjs-code-editor'].panels,
              plugins: [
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
                  // 'grapesjs-lory-slider',
                  'grapesjs-component-countdown'

              ],
              pluginsOpts: {
                  'grapesjs-plugin-ckeditor': { 
                      options: { versionCheck: false } 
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
                          rotatingPointOffset: 70
                        },
                      },
                      // Force upload of edited images by intercepting the onApplyButton event
                      onApply: (imageEditor, im) => {
                        console.log('TUI Image Editor onApply triggered');
                        
                        // Get the edited image as a blob
                        const dataURL = imageEditor.toDataURL();
                        console.log('Got image data URL, length:', dataURL.length);
                        
                        // Convert data URL to Blob
                        fetch(dataURL)
                          .then(res => res.blob())
                          .then(async blob => {
                            console.log('Converted to blob:', blob.size, 'bytes');
                            
                            try {
                              const ext = 'png';
                              const mime = 'image/png';
                              
                              // Request upload configuration
                              const pre = await fetch(presignUrl, {
                                method: 'POST',
                                headers: {
                                  'Content-Type': 'application/json',
                                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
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
                              
                              // Handle upload based on storage type
                              if (pre.storage === 'cloud') {
                                // Production cloud storage upload logic...
                                // ... (skipping details for brevity)
                                
                                try {
                                  console.log('Using proxy upload for cloud');
                                  const formData = new FormData();
                                  formData.append('file', blob, filename);
                                  formData.append('s3_url', pre.url);
                                  formData.append('s3_fields', JSON.stringify(pre.fields));
                                  formData.append('public_url', pre.public);
                                  
                                  const proxyResponse = await fetch("{{ route('web.builder.proxy-upload') }}", {
                                    method: 'POST',
                                    headers: {
                                      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    },
                                    body: formData
                                  });
                                  
                                  if (!proxyResponse.ok) {
                                    throw new Error(`Proxy upload failed: ${proxyResponse.status}`);
                                  }
                                  
                                  const result = await proxyResponse.json();
                                  console.log('Proxy upload successful for edited image!');
                                  uploadSuccessful = true;
                                  uploadedUrl = pre.public;
                                } catch (proxyError) {
                                  console.error('Proxy upload error:', proxyError);
                                }
                              } else {
                                // Local storage for development
                                try {
                                  console.log('Using local storage for edited image');
                                  
                                  // Create form data for local upload
                                  const formData = new FormData();
                                  formData.append('file', blob, filename);
                                  formData.append('filename', pre.fields.filename);
                                  formData.append('_token', pre.fields._token);
                                  
                                  // Upload to local endpoint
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
                                  uploadSuccessful = true;
                                  uploadedUrl = result.url || pre.public;
                                } catch (localError) {
                                  console.error('Local upload error:', localError);
                                }
                              }
                              
                              // Apply the URL to the image
                              if (uploadSuccessful && uploadedUrl) {
                                console.log('Setting edited image src to:', uploadedUrl);
                                const selected = editor.getSelected();
                                if (selected && selected.get('type') === 'image') {
                                  selected.set('src', uploadedUrl);
                                  
                                  // Get image dimensions more reliably
                                  let width = 0;
                                  let height = 0;
                                  
                                  try {
                                    // Try to get dimensions from the canvas if possible
                                    if (imageEditor.getCanvasWidth && typeof imageEditor.getCanvasWidth === 'function') {
                                      width = imageEditor.getCanvasWidth();
                                      height = imageEditor.getCanvasHeight();
                                    } else if (imageEditor.imageManager && imageEditor.imageManager._canvas) {
                                      // Alternative way to get dimensions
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
                            } catch (error) {
                              console.error('Error uploading edited image:', error);
                              alert('Error uploading edited image: ' + error.message);
                            }
                          });
                      },
                      // Keep the upload function for backwards compatibility
                      upload: async (blob, done) => {
                        console.log('TUI upload function called - THIS SHOULD NOT HAPPEN WITH OUR CUSTOM ONAPPLY');
                        // Existing upload code...
                      },
                    },
              },
              // Use the property on init
              styleManager: {
                sectors: [
                  // ...
                  {
                    id: 'extra',
                    name: 'Extra',
                    properties: [
                      { extend: 'filter' },
                      { extend: 'filter', property: 'backdrop-filter' },
                    ],
                  }
                ]
              },
              assetManager: {
                  upload: true,            // Enable default upload functionality
                  uploadFile: async (e) => {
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
                    
                    // Use the correct event emission method for GrapesJS
                    const am = editor.Assets || editor.AssetManager;
                    if (!am) {
                      console.error('AssetManager not available');
                      return;
                    }
                    
                    if (typeof am.trigger === 'function') {
                      am.trigger('upload:start');
                    } else if (editor.trigger) {
                      editor.trigger('asset:upload:start');
                    } else {
                      console.log('Using editor events for asset management');
                    }
                    
                    const assets = [];

                    try {
                      for (const file of files) {
                        console.log('Processing file:', file.name, file.type);
                        
                        // Request presigned URL or local upload path
                        console.log('Requesting upload URL for:', file.name);
                        const presignRes = await fetch(presignUrl, {
                          method: 'POST',
                          headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                          },
                          body: JSON.stringify({
                            mime: file.type,
                            ext : file.name.split('.').pop(),
                          }),
                        }).then(r => {
                          if (!r.ok) {
                            console.error(`Presign failed with status: ${r.status}`, r.statusText);
                            throw new Error(`Presign failed with status: ${r.status}`);
                          }
                          return r.json();
                        }).catch(error => {
                          console.error('Error in presign request:', error);
                          throw error;
                        });

                        console.log('Upload configuration received:', presignRes);
                        
                        let uploadSuccessful = false;
                        
                        // Check which storage system we're using
                        if (presignRes.storage === 'cloud' && presignRes.direct_upload) {
                          // Cloud storage (S3/R2) with direct upload for production
                          try {
                            console.log('Using cloud storage (S3/R2)');
                            
                            // Build the form data for S3
                            const formData = new FormData();
                            Object.entries(presignRes.fields).forEach(([k, v]) => {
                              console.log('Adding form field:', k);
                              formData.append(k, v);
                            });
                            formData.append('file', file);
                            
                            // Determine if we need to use no-cors mode
                            const useNoCors = presignRes.origin && !presignRes.cors_enabled;
                            
                            // Upload directly to S3/R2
                            console.log('Uploading directly to cloud storage:', presignRes.url);
                            const response = await fetch(presignRes.url, { 
                              method: 'POST', 
                              body: formData,
                              mode: useNoCors ? 'no-cors' : 'cors'
                            });
                            
                            // Handle response (success or fallback to proxy if needed)
                            const succeeded = useNoCors || response.ok || response.status === 201;
                            if (succeeded) {
                              console.log('Cloud upload successful!');
                              uploadSuccessful = true;
                            } else {
                              console.warn('Direct cloud upload failed, falling back to proxy');
                            }
                          } catch (error) {
                            console.warn('Cloud upload error:', error);
                          }
                          
                          // If direct upload failed, try proxy upload
                          if (!uploadSuccessful) {
                            try {
                              console.log('Using proxy upload for cloud storage');
                              const formData = new FormData();
                              formData.append('file', file);
                              formData.append('s3_url', presignRes.url);
                              formData.append('s3_fields', JSON.stringify(presignRes.fields));
                              formData.append('public_url', presignRes.public);
                              
                              const proxyResponse = await fetch("{{ route('web.builder.proxy-upload') }}", {
                                method: 'POST',
                                headers: {
                                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                },
                                body: formData
                              });
                              
                              if (!proxyResponse.ok) {
                                throw new Error(`Proxy upload failed: ${proxyResponse.status}`);
                              }
                              
                              console.log('Proxy upload successful!');
                              uploadSuccessful = true;
                            } catch (proxyError) {
                              console.error('Proxy upload error:', proxyError);
                              throw proxyError;
                            }
                          }
                        } else if (presignRes.storage === 'local') {
                          // Local storage for development
                          try {
                            console.log('Using local storage');
                            
                            // Build form data for local storage
                            const formData = new FormData();
                            formData.append('file', file);
                            formData.append('filename', presignRes.fields.filename);
                            formData.append('_token', presignRes.fields._token);
                            
                            // Upload to local endpoint
                            console.log('Uploading to local storage:', presignRes.url);
                            const response = await fetch(presignRes.url, {
                              method: 'POST',
                              body: formData
                            });
                            
                            if (!response.ok) {
                              throw new Error(`Local upload failed: ${response.status}`);
                            }
                            
                            const result = await response.json();
                            console.log('Local upload successful:', result);
                            uploadSuccessful = true;
                          } catch (localError) {
                            console.error('Local upload error:', localError);
                            throw localError;
                          }
                        } else {
                          throw new Error('Unknown storage configuration received');
                        }
                        
                        // Add the uploaded file URL to assets for the editor
                        assets.push({ src: presignRes.public });
                      }

                      // Push assets into GrapesJS
                      console.log('Adding assets to editor:', assets);
                      if (am.add) {
                        am.add(assets);
                      } else if (editor.AssetManager && editor.AssetManager.add) {
                        editor.AssetManager.add(assets);
                      }
                      
                      // Trigger completion event
                      if (typeof am.trigger === 'function') {
                        am.trigger('upload:complete', assets);
                      } else if (editor.trigger) {
                        editor.trigger('asset:upload:complete', assets);
                      }
                    } catch (error) {
                      console.error('Upload error:', error);
                      console.error('Error stack:', error.stack);
                      
                      if (typeof am.trigger === 'function') {
                        am.trigger('upload:error', error.message);
                      } else if (editor.trigger) {
                        editor.trigger('asset:upload:error', { error: error.message });
                      }
                      
                      alert('Upload failed: ' + error.message);
                    }
                  },
                  customFetch: async (url, opts = {}) => {
                    console.log('customFetch called for:', url);
                    try {
                      const res = await fetch(url, opts);
                      if (!res.ok) throw new Error(`Fetch failed with status: ${res.status}`);
                      return res;
                    } catch (error) {
                      console.error('customFetch error:', error);
                      throw error;
                    }
                  },
                },
              
          });

          editor.Commands.add('save-db', {
              run(editor, sender) {
                // optional: un-toggle the button’s active state
                if (sender) sender.set('active', false);

                const data = editor.getProjectData();
                fetch(actionUrl, {
                  method: 'PUT',
                  headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                  },
                  body: JSON.stringify({ projectData: data }),
                })
                .then(res => {
                  if (res.ok) alert('Saved!');
                  else alert('Error saving');
                })
                .catch(() => alert('Network error'));
              }
          });  

        editor.Panels.addButton('options',
            [{
              id: 'save-db',
              className: 'far fa-save',
              command: 'save-db',
              attributes: {
                title: 'Save Changes'
              }
            }]
        );

        editor.loadProjectData(JSON.parse(projectData));  
    </script>
@endpush
