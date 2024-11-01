@php
    $theme = $hubs[0]['theme'] === null;
@endphp

<body
    class="subpixel-antialiase no-scroll-chaining {{ $theme ? 'bg-black text-white' : 'bg-white text-black' }} h-dvh items-center justify-center"
>
    <div>
        <div class="mt-5 flex justify-center">
            <div class="relative z-10 h-10 w-11/12 pb-10 md:w-2/5">
                <img
                    class="m-auto max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px]"
                    src="{{ $imageUrl }}"
                    alt="Logo"
                />

                <h1 class="mb-5 mt-3 text-center text-2xl font-extrabold">
                    <a href="{{ config('app.url') . '/' . $inputKod }}" target="_blank">
                        <span class="kod-value-style inline-flex items-center">
                            <x-gmdi-chevron-left-r class="h-8 w-8 {{ when($theme === true, 'text-[#00FF00]') }}" />
                            <span class="align-middle">{{ $inputKod }}</span>
                            <x-gmdi-chevron-right-r class="h-8 w-8 {{ when($theme === true, 'text-[#00FF00]') }}" />
                        </span>
                    </a>
                </h1>

                @if (isset($hubs[0]['sub']))
                    @foreach ($hubs as $sub)
                        <x-hub-link :sub="$sub" :theme="$theme" :inputKod="$inputKod" wire:key="{{ $inputKod }}" />
                    @endforeach
                @endif

                <div class="py-2.5"></div>
            </div>
        </div>
    </div>
    @livewireScriptConfig
</body>
