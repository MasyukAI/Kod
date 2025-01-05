@phpd
    $theme = isset($hubs[0]) && $hubs[0]['theme'] === null;
@endphp

<!-- resources/views/livewire/hub.blade.php -->
<div class="{{ $theme ? 'bg-black text-white' : 'bg-white text-black' }} flex min-h-screen flex-col">
    <!-- Main Content -->
    <div class="flex-grow">
        <!-- Your existing content -->
        <div class="mt-5 flex justify-center">
            <div class="relative z-10 w-11/12 pb-10 md:w-2/5">
                <img
                    class="m-auto max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px]"
                    src="{{ $imageUrl }}"
                    alt="Logo"
                />

                <h1 class="mb-5 mt-3 text-center text-2xl font-extrabold">
                    <a href="{{ config('app.url') . '/' . $inputKod }}" target="_blank">
                        <span class="kod-value-style inline-flex items-center">
                            <x-gmdi-chevron-left-r class="h-8 w-8 {{ $theme ? 'text-[#00FF00]' : '' }}" />
                            <span class="align-middle">{{ $inputKod }}</span>
                            <x-gmdi-chevron-right-r class="h-8 w-8 {{ $theme ? 'text-[#00FF00]' : '' }}" />
                        </span>
                    </a>
                </h1>

                @if (isset($hubs[0]['sub']))
                    @foreach ($hubs as $sub)
                        <x-hub-link :sub="$sub" :theme="$theme" :inputKod="$inputKod" wire:key="{{ $sub->sub }}" />
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <!-- Sticky Bottom Content -->
    <div
        class="{{ $theme ? 'text-gray-300' : 'text-black' }} w-full pb-4 text-center text-[10px] lg:text-xs xl:text-sm"
    >
        @Hub
        by
        <a target="_blank" href="{{ config('app.url') }}" class="hover:text-green-400">
            {{ config('filament.domain') }}
        </a>
    </div>
</div>
