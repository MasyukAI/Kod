<div class="bg-linear-to-r from-amber-500 to-yellow-500 p-1 rounded-2xl shadow-xl mb-6">
    <x-filament::card class="bg-white dark:bg-gray-800 border-0 h-full">
        <h3 class="text-xl font-bold bg-linear-to-r from-amber-500 to-yellow-500 bg-clip-text text-transparent mb-4">
            6) Share Analytics
        </h3>
        <p class="text-lg text-gray-700 dark:text-gray-300 mb-6">Track the performance of your shared links.</p>

        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($shareClicks as $platform => $count)
                    <div
                        class="bg-linear-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 p-6 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 transform hover:scale-105 transition-all duration-200"
                    >
                        <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">{{ ucfirst($platform) }}</p>
                        <div class="flex items-center justify-between mt-4">
                            <span
                                class="text-3xl font-black bg-linear-to-r from-amber-500 to-yellow-500 bg-clip-text text-transparent"
                            >
                                {{ $count }}
                            </span>
                            <x-social-icon :platform="$platform" class="w-8 h-8 text-amber-500 dark:text-amber-400" />
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Total Shares</p>
                    </div>
                @empty
                    <div
                        class="col-span-3 bg-linear-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 p-8 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 text-center"
                    >
                        <x-heroicon-o-chart-bar class="w-16 h-16 mx-auto text-amber-500 dark:text-amber-400" />
                        <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">No sharing activity yet</p>
                    </div>
                @endforelse
            </div>

            <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <x-filament::button
                    color="primary"
                    size="lg"
                    class="shadow-lg hover:shadow-xl transition-shadow duration-200"
                    icon="heroicon-o-chart-bar"
                    href="{{ route('filament.resources.kods.analytics', ['record' => $record]) }}"
                >
                    View Detailed Analytics
                </x-filament::button>

                <div class="text-base text-gray-500 dark:text-gray-400">
                    Last updated: {{ now()->format('M d, Y H:i') }}
                </div>
            </div>
        </div>
    </x-filament::card>
</div>
