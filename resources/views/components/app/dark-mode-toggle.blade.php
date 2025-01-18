<button
    dusk="darkModeToggle"
    type="button"
    class="mx-2 hover:text-neutral-700 dark:hover:text-gray-300"
    @click="$store.theme.toggle()"
    aria-label="Toggle Dark Mode"
>
    <x-heroicon-o-sun 
        class="h-3 w-3 sm:h-3 sm:w-3 md:h-4 md:w-4 md:lg:h-4 lg:w-4 xl:h-5 xl:w-5" 
        x-show="$store.theme.dark" 
    />
    <x-heroicon-o-moon 
        class="h-3 w-3 sm:h-3 sm:w-3 md:h-4 md:w-4 lg:h-4 lg:w-4 xl:h-5 xl:w-5" 
        x-show="!$store.theme.dark" 
    />
</button> 