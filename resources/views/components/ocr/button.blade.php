<button
    wire:click="$dispatch('open-modal', { id: 'kod-ocr-modal' })"
    id="kodOcrButton"
    type="button"
    class="group relative mb-2 ms-2 inline-flex items-center justify-center overflow-hidden rounded-lg bg-linear-to-br from-teal-600 to-lime-600 p-0.5 text-[10px] font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-lime-200 group-hover:from-teal-300 group-hover:to-lime-300 lg:text-xs dark:from-teal-300 dark:to-lime-300 dark:text-white dark:hover:text-gray-900 dark:focus:ring-lime-800"
>
    <span
        class="relative rounded-md bg-kod-bg px-2 py-1 text-black transition-all duration-75 ease-in group-hover:bg-transparent lg:px-3 lg:py-1.5 dark:bg-kod-bg-dark dark:text-white dark:group-hover:bg-transparent"
    >
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 lg:size-5 group-hover:stroke-white dark:group-hover:stroke-black">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
        </svg>
    </span>
</button>
