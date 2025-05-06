@extends('layouts.builder')

@section('content')
  {{-- mount point for the full editor UI --}}
  <div id="gjs"></div>

  {{-- optional "Save" button --}}
  {{-- <button id="btn-save" style="position:absolute; top:1rem; right:1rem; z-index:9999">
    Save
  </button> --}}
@endsection

@push('scripts')
    <script>
        // Only pass data to global scope
        window.builderConfig = {
            presignUrl: @json($presignUrl),
            pageTitle: @json($pageTitle),
            projectData: @json($projectData),
            actionUrl: @json($actionUrl),
            csrfToken: document.querySelector('meta[name="csrf-token"]').content,
            proxyUploadUrl: "{{ route('web.builder.proxy-upload') }}"
        };
    </script>
@endpush
