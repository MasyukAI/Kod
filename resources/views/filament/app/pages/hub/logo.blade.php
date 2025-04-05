@php
    $record = \Livewire\Livewire::current()->record;

    $lightImageUrl = $record->hasMedia('hub-logos-light')
        ? $record->getFirstMediaUrl('hub-logos-light') . '?v=' . now()->timestamp
        : Storage::url('ui/logo.png');

    $darkImageUrl = $record->hasMedia('hub-logos-dark')
        ? $record->getFirstMediaUrl('hub-logos-dark') . '?v=' . now()->timestamp
        : Storage::url('ui/logo-dark.png');
@endphp

<div>
    <div class="flex flex-col gap-6 sm:flex-row sm:gap-8">
        {{-- Light Mode Logo --}}
        <div class="flex-1 rounded-lg bg-white dark:bg-white px-10 pb-5 text-center">
            <h3 class="py-2 text-sm font-medium text-black">Light Mode Logo</h3>
            <img
                @class([
                    'm-auto my-8 dark:bg-white bg-white',
                    // Avatar styling with better fit
                    'h-28 w-28 rounded-full border border-gray-400 object-contain transition-all duration-200' => $record->hubZone?->is_avatar,
                    // Default logo styling
                    'max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px]' => !$record->hubZone?->is_avatar,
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
        <div class="flex-1 rounded-lg bg-black dark:bg-black px-10 pb-5 text-center">
            <h3 class="py-2 text-sm font-medium text-white">Dark Mode Logo</h3>
            <img
                @class([
                    'm-auto my-8 bg-black dark:bg-black',
                    // Avatar styling with better fit
                    'h-28 w-28 rounded-full border border-gray-100 object-contain ransition-all duration-200' => $record->hubZone?->is_avatar,
                    // Default logo styling
                    'max-h-[150px] min-h-[50px] min-w-[100px] max-w-[300px]' => !$record->hubZone?->is_avatar,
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
            <label for="avatar-logo-toggle" class="inline-flex items-center cursor-pointer">
                <x-filament::input.checkbox
                    id="avatar-logo-toggle"
                    wire:model.live="avatarLogoEnabled"
                    wire:change="toggleAvatarLogo"
                />
                <span class="ml-3 text-sm">Enable avatar version of logo</span>
            </label>
        </div>
    </div>

    <div class="mt-8 mb-2">
        <div class="mt-2">
            <label for="header-toggle" class="inline-flex items-center cursor-pointer">
                <x-filament::input.checkbox
                    id="header-toggle"
                    wire:model.live="headerEnabled"
                    wire:change="toggleHeader"
                />
                <span class="ml-3 text-sm">Show Header Content</span>
            </label>
        </div>
    </div>

    <div class="my-10">
        <h3 class="mb-2 text-gray-900 dark:text-white">Header Content</h3>
        <form wire:submit="saveHeader">
            {{ $this->headerForm }}

            <div class="flex justify-start">
                <x-filament::button type="submit" wire:loading.attr="disabled" class="mt-4">Save</x-filament::button>
            </div>
        </form>
    </div>

</div>
