<img
    @click="$dispatch('clear')"
    id='kod-logo'
    class="m-auto w-40 md:w-64 cursor-pointer"
    :src="$store.theme.dark ? '{{ Storage::url('ui/logo-v2-dark.png') }}' : '{{ Storage::url('ui/logo-v2.png') }}'"
    alt="KOD"
    aria-label="KOD"
/>
