<div>
    <div id="gjs" style="display:none"></div>

    <div id="theWeb"></div>
        
    <script src="https://unpkg.com/grapesjs"></script>

    {{-- @script --}}
        <script>
            projectData = @json($projectData);
            // Initialize the editor first
            editor = grapesjs.init({
                container: '#gjs',
                autorender: false
            });
                
            // Use Livewire's $wire API to get data and set up events
            document.addEventListener('DOMContentLoaded', () => {
                try {
                    editor.loadProjectData(JSON.parse(projectData));
                    document.title = @json($pageTitle);

                    const html = editor.getHtml();
                    const css = editor.getCss();
                    const doc = new DOMParser().parseFromString(html, 'text/html');

                    // Create a document fragment to batch DOM updates
                    const fragment = document.createDocumentFragment();
                    const tempBody = document.createElement('body');

                    // Set body attributes
                    Array.from(doc.body.attributes).forEach(attr => {
                        tempBody.setAttribute(attr.name, attr.value);
                    });

                    // Set body content
                    tempBody.innerHTML = doc.body.innerHTML;

                    // Add footer
                    const footer = document.createElement('div');
                    footer.className = 'kod-micro-footer';
                    footer.innerHTML = '<a href="{{ config('app.url') }}" target="_blank">< Kod ></a>';
                    tempBody.appendChild(footer);

                    // Update body in one go
                    document.body.replaceWith(tempBody);

                    // Update styles
                    let styleElement = document.head.querySelector('style');
                    if (!styleElement) {
                        styleElement = document.createElement('style');
                        document.head.appendChild(styleElement);
                    }
                    styleElement.textContent = css;
                    
                    window.history.replaceState({}, document.title, window.location.href.replace(/\/*\?web$/, ''));
                    
                } catch (e) {
                    console.error('Error loading project data:', e);
                }
            });
        </script>
    {{-- @endscript --}}
</div>
