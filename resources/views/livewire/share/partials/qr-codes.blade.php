<div class="bg-gradient-to-r from-pink-500 to-rose-500 p-1 rounded-2xl shadow-xl mb-6">
    <x-filament::card class="bg-white dark:bg-gray-800 border-0 h-full">
        <h3 class="text-xl font-bold bg-gradient-to-r from-pink-500 to-rose-500 bg-clip-text text-transparent mb-4">
            3) QR Codes
        </h3>
        <p class="text-lg text-gray-700 dark:text-gray-300 mb-6">
            Scan to quickly access your Kod or Hub.
        </p>

        <div class="grid md:grid-cols-2 gap-8">
            {{-- Kod QR --}}
            <div class="space-y-4">
                <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Kod QR</p>
                <div class="bg-white dark:bg-gray-900 p-6 rounded-xl border-2 border-gray-100 dark:border-gray-700 shadow-lg flex justify-center">
                    <div class="inline-block transform hover:scale-105 transition-transform duration-200">
                        <img src="data:image/png;base64,{{ base64_encode($kodQr) }}" alt="Kod QR Code">
                    </div>
                </div>
                <x-filament::button
                    color="secondary"
                    class="w-full justify-center shadow-lg hover:shadow-xl transition-shadow duration-200"
                    x-data
                    x-on:click="window.open('{{ route('qr.download', ['type' => 'kod', 'slug' => $record->kod]) }}', '_blank')"
                >
                    <span class="mr-2">
                        <x-heroicon-o-arrow-down-tray class="w-5 h-5" />
                    </span>
                    Download Kod QR
                </x-filament::button>
            </div>

            {{-- Hub QR --}}
            <div class="space-y-4">
                <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Hub QR</p>
                <div class="bg-white dark:bg-gray-900 p-6 rounded-xl border-2 border-gray-100 dark:border-gray-700 shadow-lg flex justify-center">
                    <div class="inline-block transform hover:scale-105 transition-transform duration-200">
                        <img src="data:image/png;base64,{{ base64_encode($hubQr) }}" alt="Hub QR Code">
                    </div>
                </div>
                <x-filament::button
                    color="secondary"
                    class="w-full justify-center shadow-lg hover:shadow-xl transition-shadow duration-200"
                    x-data
                    x-on:click="window.open('{{ route('qr.download', ['type' => 'hub', 'slug' => $record->kod]) }}', '_blank')"
                >
                    <span class="mr-2">
                        <x-heroicon-o-arrow-down-tray class="w-5 h-5" />
                    </span>
                    Download Hub QR
                </x-filament::button>
            </div>
        </div>
    </x-filament::card>
</div>