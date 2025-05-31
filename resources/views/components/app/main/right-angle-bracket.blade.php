<!--suppress ALL -->
<div
        {{ $attributes->class(['ml-2 mr-1 justify-self-start']) }}
        x-cloak
        x-transition:enter="transition duration-300 ease-out"
        x-transition:enter-start="scale-100 opacity-0"
        x-transition:enter-end="scale-100 opacity-100"
        x-transition:leave="transition duration-300 ease-in"
        x-transition:leave-start="scale-100 opacity-100"
        x-transition:leave-end="scale-100 opacity-0"
>
    @if ($this->validKod)
        <img
                dusk="more-than-green"
                @click="$wire.call('search')"
                class="chevron-r h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                :src="$store.theme.dark ? '{{ Storage::url('ui/more-than-green-v2-dark.svg') }}' : '{{ Storage::url('ui/more-than-green-v2.svg') }}'"
                alt="more-than-green"
        />
    @elseif ($this->invalidKod)
        <img
                dusk="more-than-red"
                @click="$wire.call('search')"
                class="chevron-r h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                :src="$store.theme.dark ? '{{ Storage::url('ui/more-than-red-dark.svg') }}' : '{{ Storage::url('ui/more-than-red.svg') }}'"
                alt="more-than-red"
        />
    @else
        <img
                dusk="more-than"
                @click="$wire.call('search')"
                class="chevron-r h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                :src="$store.theme.dark ? '{{ Storage::url('ui/more-than-dark.svg') }}' : '{{ Storage::url('ui/more-than.svg') }}'"
                alt="more-than"
        />
    @endif
</div>
