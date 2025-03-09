<div class="flex items-center justify-center pt-1.5">
    @php
        $imagePath = 'ui/qr-logos/' . $filename;
    @endphp

    <img class="max-h-[50px] max-w-[50x]" src="{{ Storage::url($imagePath) }}" alt="QR Logo" />
</div>
