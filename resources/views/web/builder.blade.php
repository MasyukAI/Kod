@extends('layouts.builder')

@section('content')
<div id="gjs"></div>

<script>
window.builderConfig = {
    presignUrl: @json($presignUrl),
    pageTitle: @json($pageTitle),
    projectData: @json($projectData),
    actionUrl: @json($actionUrl),
};
</script>
@endsection