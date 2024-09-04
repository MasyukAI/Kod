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
        <img
            class="link-each-image"
            data-src="{{ asset('storage/images/presets/' . strtolower($sub->name)) . '.svg' }}"
            src="{{ asset('storage/images/presets/' . strtolower($sub->name)) . '.svg' }}"
            alt="{{ strtolower($sub->name) }}"
        />
        <span class="item-title text-center">{{ $sub->name }} < {{ $sub->sub }} ></span>
    </a>
</div>
