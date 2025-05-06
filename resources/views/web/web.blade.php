<div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.renderWebProject(
                @json($projectData),
                @json($pageTitle),
                "{{ config('app.url') }}"
            );
        });
    </script>
</div>
