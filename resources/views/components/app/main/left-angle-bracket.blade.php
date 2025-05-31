<!--suppress ALL -->
<div
        {{ $attributes->class(['ml-1 mr-2 justify-self-end']) }}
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
                dusk="less-than-green"
                @click="$dispatch('clear')"
                class="chevron-l h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                :src="$store.theme.dark ? '{{ Storage::url('ui/less-than-green-v2-dark.svg') }}' : '{{ Storage::url('ui/less-than-green-v2.svg') }}'"
                alt="less-than-green"
        />
    @elseif ($this->invalidKod)
        <img
                dusk="less-than-red"
                @click="$dispatch('clear')"
                class="chevron-l h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                :src="$store.theme.dark ? '{{ Storage::url('ui/less-than-red-dark.svg') }}' : '{{ Storage::url('ui/less-than-red.svg') }}'"
                alt="less-than-red"
        />
    @else
        <img
                dusk="less-than"
                @click="$dispatch('clear')"
                class="chevron-l h-full w-10 cursor-pointer lg:w-11 xl:w-12"
                :src="$store.theme.dark ? '{{ Storage::url('ui/less-than-dark.svg') }}' : '{{ Storage::url('ui/less-than.svg') }}'"
                alt="less-than"
        />
    @endif
</div>
