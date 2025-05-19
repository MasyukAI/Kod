<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Web Project' }}</title>
    @vite('resources/js/web.js')
</head>
<body>
    <div id="app-loading">Loading...</div>
    
    <script>
        // Ensure we have a fallback if something goes wrong
        window.addEventListener('error', function(e) {
            console.error('Global error caught:', e);
            document.body.innerHTML += '<div style="color:red">Error: ' + e.message + '</div>';
        });
        
        // Render when everything is ready
        function initRender() {
            if (typeof window.renderWebProject === 'function') {
                try {
                    window.renderWebProject(
                        @json($projectData),
                        @json($pageTitle),
                        "{{ config('app.url') }}"
                    );
                    
                    // Remove loading indicator
                    const loader = document.getElementById('app-loading');
                    if (loader) loader.remove();
                } catch (err) {
                    console.error('Failed to render project:', err);
                    document.body.innerHTML = '<div style="color:red">Failed to render project: ' + err.message + '</div>';
                }
            } else {
                console.error('renderWebProject function not found');
                document.body.innerHTML = '<div style="color:red">Error: Project renderer not available</div>';
            }
        }
        
        if (document.readyState === 'complete' || document.readyState === 'interactive') {
            setTimeout(initRender, 1);
        } else {
            document.addEventListener('DOMContentLoaded', initRender);
        }
    </script>
</body>
</html>
