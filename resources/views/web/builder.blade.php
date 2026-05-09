@extends ('layouts.builder')

@section ('content')
    <div id="gjs"></div>
    <script>
        window.builderConfig = {
            uploadUrl: @json ($uploadUrl),
            pageTitle: @json ($pageTitle),
            projectData: @json ($projectData),
            actionUrl: @json ($actionUrl),
        };
    </script>
@endsection
