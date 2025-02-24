<div class="flex flex-col gap-4">
    @foreach ($multipleDetectedKods as $kod)
        <div class="page-item-wrap bg-gradient-to-r from-green-400 via-green-500 to-green-600 rounded-2xl shadow-2xl">
            <button
                wire:click="$dispatch('kod-detected', { kod: '{{ $kod }}' })"
                class="text-decoration-none z-10 flex min-h-[60px] items-center justify-center rounded-lg py-2.5 font-inter w-full"
            >
                <span class="w-[70%] break-words text-center text-white">
                    <div class="font-bold text-lg">< {{ $kod }} ></div>
                </span>
            </button>
        </div>
    @endforeach
</div>
