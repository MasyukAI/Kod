<img
    @click="$dispatch('clear')"
    id="kod-logo"
    class="m-auto w-40 md:w-64 cursor-pointer
        filter drop-shadow-[2px_2px_4px_rgba(0,0,0,0.2)]
        dark:drop-shadow-[4px_4px_6px_rgba(255,255,255,0.2)]"
    :src="$store.theme.dark ? '{{ Storage::url('ui/logo-v2-dark.png') }}' : '{{ Storage::url('ui/logo-v2.png') }}'"
    alt="KOD"
    aria-label="KOD"
/>