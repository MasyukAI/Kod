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
                          },
                      },
                  }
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
