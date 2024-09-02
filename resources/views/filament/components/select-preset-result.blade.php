<div class="relative flex rounded-md">
    <div class="flex">
        <div class="px-2 py-3">
            <div class="h-10 w-10">
                <img
                    src="{{ url('/assets/images/' . $image . '.svg') }}"
                    alt="{{ $name }}"
                    role="img"
                    class="h-full w-full overflow-hidden object-cover shadow"
                />
            </div>
        </div>
        <div class="flex flex-col justify-center py-2 pl-3">
            <p class="pb-1 text-sm font-bold">{{ $name }}</p>
            <div class="flex flex-col items-start">
                <p class="text-xs leading-5">< {{ $sub }} ></p>
            </div>
        </div>
    </div>
</div>
