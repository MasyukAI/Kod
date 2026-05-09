<div class="sticky-bar w-full p-4 text-[10px] text-neutral-700 lg:text-xs xl:text-sm dark:text-kod-text-dark">
    <div class="flex w-full flex-wrap justify-between">
        <div class="left-side">
            {{--            <a href="https://{{ config('filament.directory_domain') }}" class="mx-2 hover:text-black dark:hover:text-white">--}}
            {{--                Directory--}}
            {{--            </a>--}}
            <a href="{{ route('howkodworks') }}" class="mr-2 hover:text-black dark:hover:text-white"> How KOD Works </a>
        </div>

        <div class="right-side">
            <a href="{{ route('about') }}" class="mx-2 hover:text-black dark:hover:text-white">About</a>
            <a href="{{ route('privacy') }}" class="mx-2 hover:text-black dark:hover:text-white">Privacy</a>
            <a href="{{ route('terms') }}" class="mx-2 hover:text-black dark:hover:text-white">Terms</a>
            <x-app.settings />
        </div>
    </div>
</div>
