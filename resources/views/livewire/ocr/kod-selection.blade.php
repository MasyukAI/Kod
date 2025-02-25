<div class="flex flex-col gap-4">
    @foreach ($multipleDetectedKods as $kod)
        <div class="page-item-wrap bg-gradient-to-r from-green-400 via-green-500 to-green-600 rounded-2xl shadow-2xl">
            <a href="{{ config('app.url').'/'.$kod }}"
               target="_self"
               class="unstyled-link"
               @click.prevent="window.location.href = $el.getAttribute('href') + '?image'">
                <button
                        class="text-decoration-none z-10 flex min-h-[60px] items-center justify-center rounded-lg py-2.5 font-inter w-full"
                >
                    <span class="w-[70%] font-bold text-lg break-words text-center text-white">
                        &lt; {{ $kod }} &gt;
                    </span>
                </button>
            </a>
        </div>
    @endforeach
</div>
