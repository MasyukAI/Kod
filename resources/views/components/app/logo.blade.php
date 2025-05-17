<img
    @click="$dispatch('clear')"
    id='kod-logo'
    class="m-auto w-28 cursor-pointer lg:w-32 xl:w-36"
    :src="$store.theme.dark ? '{{ Storage::url('ui/logo-v2-dark.png') }}' : '{{ Storage::url('ui/logo-v2.png') }}'"
    alt="Kod"
    aria-label="Kod"
/>
