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

        <script src="https://unpkg.com/grapesjs"></script>
        <script src="https://unpkg.com/grapesjs-preset-webpage"></script>
        <script src="https://unpkg.com/grapesjs-plugin-ckeditor"></script>
        <script src="https://unpkg.com/grapesjs-blocks-basic"></script>

        <script type="text/javascript">
            var editor = grapesjs.init({
                // fromElement: 1,
                container: '#gjs',
                components: '',
                plugins: [
                    'grapesjs-preset-webpage', 
                    'grapesjs-plugin-ckeditor', 
                    'gjs-blocks-basic'
                ],
                pluginsOpts: {
                    // 'grapesjs-preset-webpage': {
                    // // options
                    // },
                    'grapesjs-plugin-ckeditor': { 
                        options: { versionCheck: false } 
                    },
                    // "gjs-blocks-basic": {
                    //     /* ...options */
                    // }
                }
            });

            window.editor = editor;
        </script>
    </div>
</div>



