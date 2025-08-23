<x-filament-companies::grid-section md="2">
    <x-slot name="title">
        {{ __('filament-companies-old::default.grid_section_titles.profile_information') }}
    </x-slot>

    <x-slot name="description">
        {{ __('filament-companies-old::default.grid_section_descriptions.profile_information') }}
    </x-slot>

    <x-filament::section>
        <x-filament-schemas::form wire:submit="updateProfileInformation">
            @if (Wallo\FilamentCompanies\FilamentCompanies::managesProfilePhotos())
                <div x-data="{ photoName: null, photoPreview: null }" class="space-y-4">
                    {{-- Hidden file input --}}
                    <input
                        id="photo" {{-- add id so the label can target it --}}
                    type="file"
                        class="hidden"
                        wire:model.live="photo"
                        x-ref="photo"
                        accept="image/jpeg,image/png"
                        x-on:change="
                            photoName = $refs.photo.files[0].name;
                            const reader = new FileReader();
                            reader.onload = (e) => { photoPreview = e.target.result };
                            reader.readAsDataURL($refs.photo.files[0]);
                        "
                    />

                    {{-- Label + avatar --}}
                    <div class="flex flex-col items-center text-center space-y-2">
                        <label
                            for="photo"
                            class="fi-fo-field-wrp-label inline-flex items-center gap-x-3 text-sm font-medium"
                        >
                            {{ __('filament-companies-old::default.labels.photo') }}
                        </label>

                        <div x-show="! photoPreview" class="flex justify-center">
                            <x-filament-panels::avatar.user style="height: 5rem; width: 5rem;" />
                        </div>

                        <template x-if="photoPreview">
                            <div class="flex justify-center">
                                <img :src="photoPreview" style="height: 5rem; width: 5rem; border-radius: 9999px; object-fit: cover;">
                            </div>
                        </template>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex justify-center space-x-2">
                        <div x-show="!photoPreview">
                            <x-filament::button size="sm" x-on:click.prevent="$refs.photo.click()">
                                {{ __('filament-companies-old::default.buttons.new_photo') }}
                            </x-filament::button>
                        </div>

                        <div x-show="photoPreview">
                            <x-filament::button
                                size="sm"
                                type="submit"
                                wire:loading.attr="disabled"
                                wire:target="updateProfileInformation"
                            >
                                <div class="flex items-center gap-x-2">
                                    <x-filament::loading-indicator class="h-4 w-4" wire:loading wire:target="updateProfileInformation" />
                                    <span wire:loading.remove wire:target="updateProfileInformation">{{ __('Save Photo') }}</span>
                                    <span wire:loading wire:target="updateProfileInformation">{{ __('Saving...') }}</span>
                                </div>
                            </x-filament::button>
                        </div>

                        <div x-show="photoPreview">
                            <x-filament::button size="sm" color="gray" x-on:click.prevent="photoPreview = null">
                                {{ __('Cancel') }}
                            </x-filament::button>
                        </div>

                        @if ($this->user->profile_photo_path)
                            <div x-show="!photoPreview">
                                <x-filament::button size="sm" color="danger" wire:click="deleteProfilePhoto">
                                    {{ __('filament-companies-old::default.buttons.remove_photo') }}
                                </x-filament::button>
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-center">
                        <x-filament-companies::input-error for="photo" />
                    </div>
                </div>
            @endif

            {{-- Name --}}
            <x-filament-forms::field-wrapper
                id="name"
                statePath="name"
                required="required"
                label="{{ __('filament-companies-old::default.fields.name') }}"
            >
                <x-filament::input.wrapper class="overflow-hidden">
                    <x-filament::input id="name" type="text" maxlength="255" required wire:model="state.name" autocomplete="name" />
                </x-filament::input.wrapper>
            </x-filament-forms::field-wrapper>

            {{-- Email --}}
            <x-filament-forms::field-wrapper
                id="email"
                statePath="email"
                required="required"
                label="{{ __('filament-companies-old::default.fields.email') }}"
            >
                <x-filament::input.wrapper class="overflow-hidden">
                    <x-filament::input id="email" type="email" wire:model="state.email" maxlength="255" required autocomplete="username" />
                </x-filament::input.wrapper>

                {{-- (rest of your email verification UI unchanged) --}}
                {{-- ... --}}
            </x-filament-forms::field-wrapper>

            {{-- Country + ISO2 (unchanged) --}}
            {{-- ... --}}

            {{-- Main Save Button (unchanged) --}}
            {{-- ... --}}

        </x-filament-schemas::form>
    </x-filament::section>
</x-filament-companies::grid-section>
