<div class="relative flex rounded-md">
    <div class="flex">
        <div class="px-2 py-3">
            <div class="h-12 w-12">
                <img
                    src="{{ asset('storage/images/presets/' . $image . '.svg?v=' . time()) }}"
                    alt="{{ $name }}"
                    role="img"
                    class="h-full w-full overflow-hidden object-cover shadow"
                />
            </div>
        </div>
        <div class="flex flex-col justify-center py-2 pl-3">
            <p class="pb-1 text-base font-bold">{{ $name }}</p>
            <div class="flex flex-col items-start">
                <p class="text-base leading-5">< {{ $sub }} ></p>
            </div>
        </div>
    </div>
</div>
