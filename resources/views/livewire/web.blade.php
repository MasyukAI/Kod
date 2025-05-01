<div>
    <button wire:click="saveContent(editor.getProjectData())"
        class="mt-4 px-4 py-2 bg-blue-500 text-black rounded hover:bg-blue-600">
        Save
    </button>

    <div 
        wire:ignore
        id="gjs"
        x-data="{}"
    >
    </div>

        <script src="https://unpkg.com/grapesjs"></script>
        <script src="https://unpkg.com/grapesjs-preset-webpage"></script>
        <script src="https://unpkg.com/grapesjs-plugin-ckeditor"></script>
        <script src="https://unpkg.com/grapesjs-blocks-basic"></script>
        <script src="https://unpkg.com/grapesjs-tui-image-editor"></script>

        @script
            <script>
                // Initialize the editor first
                editor = grapesjs.init({
                    container: '#gjs',
                    plugins: [
                        'grapesjs-preset-webpage', 
                        'grapesjs-plugin-ckeditor', 
                        'gjs-blocks-basic',
                        'grapesjs-tui-image-editor'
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
                    storageManager: {
                        type: 'none',
                    }
                });
                
                // Use Livewire's $wire API to get data and set up events
                document.addEventListener('livewire:initialized', () => {
                    if ($wire.message) {
                        try {
                            editor.loadProjectData(JSON.parse($wire.message));
                        } catch(e) {
                            console.error('Error loading project data:', e);
                        }
                    }
                });
            </script>
        @endscript
</div>



