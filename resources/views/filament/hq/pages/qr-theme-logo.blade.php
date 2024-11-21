<div class="flex items-center justify-center pt-1.5">
    @php
        $imagePath = 'storage/images/system-qr-logos/' . $filename;
    @endphp

    @if (file_exists(public_path($imagePath)))
        <img class="max-h-[50px] max-w-[50x]" src="{{ asset($imagePath) }}" alt="QR Logo" />
    @endif
</div>
