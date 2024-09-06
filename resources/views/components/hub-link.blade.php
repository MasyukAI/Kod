@props([
    'sub' => $sub,
])

<div class="page-item-wrap relative">
    <div class="page-item flex-both-center absolute"></div>
    <a
        target="_blank"
        class="page-item-each flex-both-center py-10"
        href="{{ config('app.url') . '/' . $sub->sub }}"
        data-type="page_item"
    >
        @php
            $imagePath = 'storage/images/presets/' . strtolower($sub->name) . '.svg';
        @endphp

        @if (file_exists(public_path($imagePath)))
            <img
                class="link-each-image"
                data-src="{{ asset($imagePath) }}"
                src="{{ asset($imagePath) }}"
                alt="{{ strtolower($sub->name) }}"
            />
        @else
            <!-- Optional: Use a default image or placeholder -->
            <img
                class="link-each-image"
                src="{{ asset('storage/images/presets/placeholder.svg') }}"
                alt="placeholder"
            />
        @endif

        <span class="item-title text-center">{{ $sub->name }} < {{ $sub->sub }} ></span>
    </a>
</div>
