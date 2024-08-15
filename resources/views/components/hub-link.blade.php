@props([
    'sub' => $sub,
])

<div class="page-item-wrap relative">
    <div class="page-item flex-both-center absolute"></div>
    <a
        target="_blank"
        class="page-item-each flex-both-center py-10"
        href="{{ config('app.url') . '/' . $sub->sub }}"
        data-id="261685"
        data-type="page_item"
    >
        <img
            class="link-each-image"
            data-src="assets/images/{{ $sub->name }}.svg"
            src="assets/images/{{ $sub->name }}.svg"
            alt="{{ $sub->name }}"
        />
        <span class="item-title text-center">{{ $sub->name }} < {{ $sub->sub }} ></span>
    </a>
</div>
