<div class="flex flex-col gap-4">
    @foreach ($multipleDetectedKods as $kod)
        @php
            $formattedKod = preg_replace('/\s*\/\s*/', ' / ', $kod);
            $length = strlen($formattedKod);
            $fontClass = $length >= 36 ? 'text-sm' : ($length >= 26 ? 'text-md' : ($length >= 16 ? 'text-lg' : 'text-xl'));
        @endphp
        <div class="page-item-wrap bg-linear-to-r from-green-400 via-green-500 to-green-600 rounded-2xl shadow-2xl">
            <a
                href="{{ config('app.url').'/'.$kod }}"
                target="_self"
                class="unstyled-link"
                @click.prevent="window.location.href = $el.getAttribute('href') + '?image'"
            >
                <button
                    class="text-decoration-none z-10 flex min-h-[60px] items-center justify-center rounded-lg py-2.5 font-inter w-full"
                >
                    <span class="w-[90%] font-bold break-words text-center text-white {{ $fontClass }}">
                        &lt; {{ $formattedKod }} &gt;
                    </span>
                </button>
            </a>
        </div>
    @endforeach
</div>
