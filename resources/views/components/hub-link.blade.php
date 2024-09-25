@props([
    'sub' => $sub,
])

<div class="page-item-wrap relative">
    <div class="page-item flex-both-center absolute"></div>
    <a target="_blank" class="page-item-each flex-both-center py-10" href="{{ $sub->url }}" data-type="page_item">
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
        @endif

        <span class="item-title text-center">
            <div>{{ $sub->name }}</div>
            <div>< {{ $sub->fullSub }} ></div>
        </span>
    </a>
</div>
