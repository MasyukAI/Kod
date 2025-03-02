<img
    @click="$dispatch('clear')"
    class="m-auto w-28 cursor-pointer lg:w-32 xl:w-36"
    :src="$store.theme.dark ? '{{ Storage::url('images/ui/logo-dark.png') }}' : '{{ Storage::url('images/ui/logo.png') }}'"
    alt="Kod"
    aria-label="Kod"
/>
