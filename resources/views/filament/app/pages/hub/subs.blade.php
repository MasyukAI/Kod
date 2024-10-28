<div class="mx-auto my-3 w-full max-w-3xl">
    <a
        target="_blank"
        class="z-10 flex min-h-[60px] items-center justify-start gap-4 overflow-hidden rounded-lg bg-gray-100 px-4 py-2.5 font-inter text-base font-medium text-[#1F365C] transition"
        href="{{ config('app.url') . '/' . $getRecord()->fullKod }}"
    >
        @php
            $imagePath = 'storage/images/presets/' . strtolower($getRecord()->name) . '.svg';
        @endphp

        @if (file_exists(public_path($imagePath)))
            <img
                class="h-10 w-10 flex-shrink-0 rounded-[8px] object-cover"
                src="{{ asset($imagePath) }}"
                alt="{{ strtolower($getRecord()->name) }} Logo"
                loading="lazy"
            />
        @endif

        <span class="flex-1 text-center">
            <div>{{ $getRecord()->name }}</div>
            <div>< {{ $getRecord()->fullKod }} ></div>
        </span>
    </a>
</div>
