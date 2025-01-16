<div class="sticky-bar w-full p-4 text-[10px] text-neutral-700 lg:text-xs xl:text-sm dark:text-gray-300">
    <div class="flex w-full flex-wrap justify-between">
        <div class="left-side">
            <a href="https://{{ config('filament.directory_domain') }}" class="mx-2 hover:text-black dark:hover:text-white">
                Directory
            </a>
            <a href="{{ route('howkodworks') }}" class="mx-2 hover:text-black dark:hover:text-white">
                How Kod Works
            </a>
        </div>

        <div class="right-side">
            <a href="{{ route('about') }}" class="mx-2 hover:text-black dark:hover:text-white">About</a>
            <a href="{{ route('privacy') }}" class="mx-2 hover:text-black dark:hover:text-white">Privacy</a>
            <a href="{{ route('terms') }}" class="mx-2 hover:text-black dark:hover:text-white">Terms</a>
            <button
                dusk="darkModeToggle"
                type="button"
                class="mx-2 hover:text-neutral-700 dark:hover:text-gray-300"
                @click="$store.theme.toggle()"
                aria-label="Toggle Dark Mode"
            >
                <x-heroicon-o-sun class="h-3 w-3 sm:h-3 sm:w-3 md:h-4 md:w-4 md:lg:h-4 lg:w-4 xl:h-5 xl:w-5" x-show="$store.theme.dark" />
                <x-heroicon-o-moon class="h-3 w-3 sm:h-3 sm:w-3 md:h-4 md:w-4 lg:h-4 lg:w-4 xl:h-5 xl:w-5" x-show="!$store.theme.dark" />
            </button>
        </div>
    </div>
</div> 