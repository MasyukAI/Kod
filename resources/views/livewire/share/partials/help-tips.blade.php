<div class="bg-gradient-to-r from-yellow-500 to-lime-500 p-1 rounded-2xl shadow-xl">
    <x-filament::card class="bg-white dark:bg-gray-800 border-0 h-full">
        <h3 class="text-xl font-bold bg-gradient-to-r from-yellow-500 to-lime-500 bg-clip-text text-transparent mb-6">
            7) Help & Tips
        </h3>
        <div class="space-y-6">
            <div class="flex items-start space-x-4 bg-gray-50 dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-700 transform hover:scale-102 transition-all duration-200">
                <x-dynamic-component :component="'heroicon-o-light-bulb'" class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-1" />
                <p class="text-lg text-gray-700 dark:text-gray-300">
                    Share your Kod using angle brackets (e.g. <code class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded font-mono">< {{ $record->kod }} ></code>) to make it instantly recognizable.
                </p>
            </div>
            <div class="flex items-start space-x-4 bg-gray-50 dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-700 transform hover:scale-102 transition-all duration-200">
                <x-dynamic-component :component="'heroicon-o-globe-alt'" class="w-6 h-6 text-lime-500 flex-shrink-0 mt-1" />
                <p class="text-lg text-gray-700 dark:text-gray-300">
                    Your Hub (<code class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded font-mono">< @{{ $record->kod }} ></code>) showcases all your Sub Kods in one place.
                </p>
            </div>
            <div class="flex items-start space-x-4 bg-gray-50 dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-700 transform hover:scale-102 transition-all duration-200">
                <x-dynamic-component :component="'heroicon-o-qr-code'" class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-1" />
                <p class="text-lg text-gray-700 dark:text-gray-300">
                    Use QR codes for easy offline-to-online sharing at events or in print materials.
                </p>
            </div>
        </div>
    </x-filament::card>
</div>