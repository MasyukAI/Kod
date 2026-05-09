@php
    $record = \Livewire\Livewire::current()->record;

    $lightImageUrl = $record->hasMedia('hub-logos-light')
        ? $record->getFirstMediaUrl('hub-logos-light') . '?v=' . now()->timestamp
        : Storage::url('ui/logo-v2.png');

    $darkImageUrl = $record->hasMedia('hub-logos-dark')
        ? $record->getFirstMediaUrl('hub-logos-dark') . '?v=' . now()->timestamp
        : Storage::url('ui/logo-v2-dark.png');
@endphp

<div>
    <div class="flex flex-col gap-6 sm:flex-row sm:gap-8">
        {{-- Light Mode Logo --}}
        <div
            class="flex-1 rounded-lg bg-[#d8f3dc] px-10 pb-5 text-center shadow-2xl shadow-gray-800 dark:shadow-gray-950"
        >
            <h3 class="py-5 text-sm font-medium text-black">Light Mode Logo</h3>
            <img
                @class ([
                    'm-auto my-8',
                    // Avatar styling with better fit
                    'h-24 w-24 rounded-full border border-gray-400 object-contain transition-all duration-200' =>
                        $record->hubZone?->is_avatar,

                    // Default logo styling
                    'max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px]' =>
                        !$record->hubZone?->is_avatar && !str_contains($lightImageUrl, 'logo-v2'),

                    // Logo-v2 styling with max width 256px + light mode drop shadow
                    'max-h-[150px] min-h-[50px] min-w-[100px] max-w-[160px] object-contain filter drop-shadow-[2px_2px_4px_rgba(0,0,0,0.2)]' =>
                        !$record->hubZone?->is_avatar && str_contains($lightImageUrl, 'logo-v2')
                ])
                src="{{ $lightImageUrl }}"
                alt="Light Mode Logo"
            />

            <div class="flex flex-col items-center space-y-2">
                <div class="mb-3 flex gap-x-3">
                    <x-filament::button wire:loading.attr="disabled" wire:click="mountTableAction('upload-logo-light')">
                        @if ($record->hasMedia('hub-logos-light'))
                            {{ __('Replace Logo') }}
                        @else
                            {{ __('Upload Logo') }}
                        @endif
                    </x-filament::button>

                    @if ($record->hasMedia('hub-logos-light'))
                        <x-filament::button
                            wire:click="delete('light')"
                            wire:confirm="Are you sure you want to  delete the light mode logo?"
                        >
                            {{ __('Delete') }}
                        </x-filament::button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Dark Mode Logo --}}
        <div
            class="flex-1 rounded-lg bg-[#002921] px-10 pb-5 text-center shadow-2xl shadow-gray-800 dark:shadow-gray-950"
        >
            <h3 class="py-5 text-sm font-medium text-white">Dark Mode Logo</h3>
            <img
                @class ([
                    'm-auto my-8',
                    // Avatar styling with better fit
                    'h-24 w-24 rounded-full border border-gray-100 object-contain transition-all duration-200' =>
                        $record->hubZone?->is_avatar,

                    // Default logo styling
                    'max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px]' =>
                        !$record->hubZone?->is_avatar && !str_contains($darkImageUrl, 'logo-v2'),

                    // Logo-v2 styling with max width 256px + dark mode drop shadow
                    'max-h-[150px] min-h-[50px] min-w-[100px] max-w-[160px] object-contain dark:filter dark:drop-shadow-[4px_4px_6px_rgba(255,255,255,0.2)]' =>
                        !$record->hubZone?->is_avatar && str_contains($darkImageUrl, 'logo-v2')
                ])
                src="{{ $darkImageUrl }}"
                alt="Dark Mode Logo"
            />

            <div class="flex flex-col items-center space-y-2">
                <div class="mb-3 flex gap-x-3">
                    <x-filament::button wire:loading.attr="disabled" wire:click="mountTableAction('upload-logo-dark')">
                        @if ($record->hasMedia('hub-logos-dark'))
                            {{ __('Replace Logo') }}
                        @else
                            {{ __('Upload Logo') }}
                        @endif
                    </x-filament::button>

                    @if ($record->hasMedia('hub-logos-dark'))
                        <x-filament::button
                            wire:click="delete('dark')"
                            wire:confirm="Are you sure you want to delete the dark mode logo?"
                        >
                            {{ __('Delete') }}
                        </x-filament::button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 mb-2">
        <div class="mt-2">
            <div class="flex items-center">
                <label for="avatar-logo-toggle" class="relative inline-flex items-center cursor-pointer">
                    <input
                        type="checkbox"
                        id="avatar-logo-toggle"
                        class="sr-only peer"
                        wire:model.live="avatarLogoEnabled"
                        wire:change="toggleAvatarLogo"
                    />
                    <div
                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"
                    ></div>
                    <span class="ml-3 text-sm font-medium">Enable avatar version of logo</span>
                </label>
            </div>
        </div>
    </div>

    <div class="mt-14">
        <h3 class="mb-2 text-gray-900 dark:text-white">Header Content</h3>
        <form wire:submit="saveHeader">
            {{ $this->headerForm }}

            <div class="flex justify-start">
                <x-filament::button type="submit" wire:loading.attr="disabled" class="mt-4">Save</x-filament::button>
            </div>
        </form>

        <div class="mt-10 mb-10">
            <div class="flex items-center">
                <label for="header-toggle" class="relative inline-flex items-center cursor-pointer">
                    <input
                        type="checkbox"
                        id="header-toggle"
                        class="sr-only peer"
                        wire:model.live="headerEnabled"
                        wire:change="toggleHeader"
                    />
                    <div
                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"
                    ></div>
                    <span class="ml-3 text-sm font-medium">Show Header Content</span>
                </label>
            </div>
        </div>
    </div>
</div>
