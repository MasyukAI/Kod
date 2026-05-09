<img
    @click="$dispatch('clear')"
    id="kod-logo"
    class="m-auto w-40 md:w-64 cursor-pointer
{{--        filter drop-shadow-[2px_2px_4px_rgba(0,0,0,0.2)]--}}
{{--        dark:drop-shadow-[4px_4px_6px_rgba(255,255,255,0.2)]"--}}
        filter drop-shadow-[4px_4px_8px_rgba(0,0,0,0.3)]
        dark:drop-shadow-[6px_6px_12px_rgba(255,255,255,0.3)]
        hover:drop-shadow-[8px_8px_16px_rgba(0,128,0,0.4)]
        dark:hover:drop-shadow-[8px_8px_16px_rgba(184,255,0,0.4)]
        transition-all duration-700 ease-out
        hover:brightness-110 dark:hover:brightness-125"
    :src="$store.theme.dark ? '{{ Storage::url('ui/logo-v2-dark.png') }}' : '{{ Storage::url('ui/logo-v2.png') }}'"
    alt="KOD"
    aria-label="KOD"
/>
