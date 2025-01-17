@props([
    'sub' => $sub,
    'inputKod' => $inputKod,
    'theme' => $theme,
])

<div class="border-green-500 border-[0.5px] page-item-wrap animate-glow-border bg-gradient-to-r from-green-400 via-green-500 to-green-600 rounded-2xl shadow-2xl">
    {{-- <div class="page-item absolute flex items-center justify-center"></div> --}}
    <a
        target="_blank"
        class="text-decoration-none z-10 flex min-h-[60px] items-center justify-center rounded-lg py-2.5 font-inter"
        href="{{ config('app.url') . '/' . $inputKod . '/' . $sub->sub }}"
        data-type="page_item"
    >
        @php
            $imagePath = 'images/presets/' . strtolower($sub->logo) . '.svg';
        @endphp

        <img
            class="absolute left-[12px] block h-[43px] w-[43px] rounded-[8px] object-cover align-middle"
            src="{{ Storage::url($imagePath) }}"
            alt="{{ strtolower($sub->name) }}"
        />

        <span class="w-[70%] break-words text-center text-white">
            <div class="font-bold text-lg">{{ $sub->name }}</div>
            <div class="text-gray-200 text-xs font-light">< {{ $inputKod . '/' . $sub->sub }} ></div>
        </span>
    </a>
</div>
