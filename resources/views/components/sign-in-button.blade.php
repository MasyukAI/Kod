<button
    @click="window.location.href = 'https://{{ config('filament.app_domain') }}'"
    id="signInButton"
    type="button"
    class="group relative mb-2 me-2 inline-flex items-center justify-center overflow-hidden rounded-lg bg-gradient-to-br from-teal-300 to-lime-300 p-0.5 text-[10px] font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-lime-200 group-hover:from-teal-300 group-hover:to-lime-300 lg:text-xs dark:text-white dark:hover:text-gray-900 dark:focus:ring-lime-800"
>
    <span class="relative rounded-md bg-white px-2 py-1 text-black transition-all duration-75 ease-in group-hover:bg-opacity-0 lg:px-3 lg:py-1.5 dark:bg-black dark:text-white dark:hover:text-black">
        Sign In
    </span>
</button> 