<div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 p-1 rounded-2xl shadow-xl mb-6">
    <x-filament::card class="bg-white dark:bg-gray-800 border-0 h-full">
        <div class="space-y-3">
            <h2 class="text-3xl font-black bg-gradient-to-r from-indigo-500 to-purple-600 bg-clip-text text-transparent">
                Share Your Kod: {{ $record->name }}
            </h2>
            <p class="text-lg text-gray-700 dark:text-gray-300">
                Use these powerful tools to share <code class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-purple-600 dark:text-purple-400 font-mono">< {{ $record->kod }} ></code>, its Hub, and any Sub(s).
            </p>
        </div>
    </x-filament::card>
</div>
