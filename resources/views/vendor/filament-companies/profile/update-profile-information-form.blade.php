<x-filament-companies::grid-section md="2">
    <x-slot name="title">
        {{ __('filament-companies::default.grid_section_titles.profile_information') }}
    </x-slot>

    <x-slot name="description">
        {{ __('filament-companies::default.grid_section_descriptions.profile_information') }}
    </x-slot>

    <x-filament::section>
        <x-filament-panels::form wire:submit="updateProfileInformation">
            <!-- Profile Photo -->
            @if (Wallo\FilamentCompanies\FilamentCompanies::managesProfilePhotos())
                <div x-data="{ photoName: null, photoPreview: null }" class="space-y-4">
                    <!-- Profile Photo File Input -->
                    <input type="file" class="hidden"
                        wire:model.live="photo"
                        x-ref="photo"
                        accept="image/jpeg,image/png"
                        x-on:change="
                                photoName = $refs.photo.files[0].name;
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    photoPreview = e.target.result;
                                };
                                reader.readAsDataURL($refs.photo.files[0]);
                    " />

                    <!-- Photo Section - Centered -->
                    <div class="flex flex-col items-center text-center space-y-2">
                        <x-filament-forms::field-wrapper.label for="photo">
                            {{ __('filament-companies::default.labels.photo') }}
                        </x-filament-forms::field-wrapper.label>

                        <!-- Current Profile Photo -->
                        <div x-show="! photoPreview" class="flex justify-center">
                            <x-filament-panels::avatar.user style="height: 5rem; width: 5rem;" />
                        </div>

                        <!-- New Profile Photo Preview -->
                        <template x-if="photoPreview">
                            <div class="flex justify-center">
                                <img :src="photoPreview" style="height: 5rem; width: 5rem; border-radius: 9999px; object-fit: cover;">
                            </div>
                        </template>
                    </div>

                    <!-- Buttons - Centered -->
                    <div class="flex justify-center space-x-2">
                        <!-- Show New Photo button when no photo is being previewed -->
                        <div x-show="!photoPreview">
                            <x-filament::button size="sm" x-on:click.prevent="$refs.photo.click()">
                                {{ __('filament-companies::default.buttons.new_photo') }}
                            </x-filament::button>
                        </div>

                        <!-- Show Save button when a photo is being previewed -->
                        <div x-show="photoPreview">
                            <x-filament::button
                                size="sm"
                                type="submit"
                                wire:loading.attr="disabled"
                                wire:target="updateProfileInformation">
                                <div class="flex items-center gap-x-2">
                                    <x-filament::loading-indicator class="h-4 w-4" wire:loading wire:target="updateProfileInformation" />
                                    <span wire:loading.remove wire:target="updateProfileInformation">
                                        {{ __('Save Photo') }}
                                    </span>
                                    <span wire:loading wire:target="updateProfileInformation">
                                        {{ __('Saving...') }}
                                    </span>
                                </div>
                            </x-filament::button>
                        </div>

                        <!-- Cancel button when a photo is being previewed -->
                        <div x-show="photoPreview">
                            <x-filament::button
                                size="sm"
                                color="gray"
                                x-on:click.prevent="photoPreview = null">
                                {{ __('Cancel') }}
                            </x-filament::button>
                        </div>

                        <!-- Remove Photo button (only shown when not previewing a new photo) -->
                        @if ($this->user->profile_photo_path)
                            <div x-show="!photoPreview">
                                <x-filament::button size="sm" color="danger" wire:click="deleteProfilePhoto">
                                    {{ __('filament-companies::default.buttons.remove_photo') }}
                                </x-filament::button>
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-center">
                        <x-filament-companies::input-error for="photo" />
                    </div>
                </div>
            @endif

            <!-- Name -->
            <x-filament-forms::field-wrapper id="name" statePath="name" required="required" label="{{ __('filament-companies::default.fields.name') }}">
                <x-filament::input.wrapper class="overflow-hidden">
                    <x-filament::input id="name" type="text" maxLength="255" required="required" wire:model="state.name" autocomplete="name" />
                </x-filament::input.wrapper>
            </x-filament-forms::field-wrapper>

            <!-- Email -->
            <x-filament-forms::field-wrapper id="email" statePath="email" required="required" label="{{ __('filament-companies::default.fields.email') }}">
                <x-filament::input.wrapper class="overflow-hidden">
                    <x-filament::input id="email" type="email" wire:model="state.email" maxLength="255" required="required" autocomplete="username" />
                </x-filament::input.wrapper>
                @if(method_exists($this->user, 'getPendingEmail') && $pendingEmail = $this->user->getPendingEmail())
                    <div x-data="{ checking: false, statusChecked: false, lastCheckedTime: '' }" class="space-y-2">
                        <p class="text-sm text-amber-600 mt-1" :class="{ 'animate-pulse': checking, 'bg-amber-50 p-2 rounded-md': statusChecked }">
                            <span>{{ __('A verification link has been sent to :email. Once verified, your email will be updated.', ['email' => $pendingEmail]) }}</span>
                            <span x-show="statusChecked" x-cloak class="block text-xs italic mt-1">
                                Last checked: <span x-text="lastCheckedTime"></span>
                            </span>
                        </p>
                        <div class="mt-2 flex items-start gap-x-2 flex-wrap">
                            <x-filament::button
                                size="sm"
                                wire:click="$refresh"
                                wire:loading.attr="disabled"
                                x-on:click="checking = true; setTimeout(() => {
                                    checking = false;
                                    statusChecked = true;
                                    lastCheckedTime = new Date().toLocaleTimeString();
                                }, 500)"
                                :color="$pendingEmail ? 'warning' : 'primary'">
                                <div class="flex items-center gap-x-2">
                                    <span x-show="!checking">{{ __('Check Verification Status') }}</span>
                                    <span x-show="checking" x-cloak class="flex items-center gap-x-2">
                                        <x-filament::loading-indicator class="h-4 w-4" />
                                        {{ __('Checking...') }}
                                    </span>
                                </div>
                            </x-filament::button>

                            <x-filament::button size="sm" wire:click="resendVerificationEmail" wire:loading.attr="disabled" wire:target="resendVerificationEmail">
                                <div class="flex items-center gap-x-2">
                                    <span wire:loading.remove wire:target="resendVerificationEmail">
                                        {{ __('Resend Verification Email') }}
                                    </span>
                                    <span wire:loading wire:target="resendVerificationEmail">
                                        {{ __('Sending...') }}
                                    </span>
                                </div>
                            </x-filament::button>

                            <x-filament::button
                                size="sm"
                                color="danger"
                                wire:click="cancelPendingEmail"
                                wire:loading.attr="disabled"
                                wire:target="cancelPendingEmail"
                                wire:confirm="Are you sure you want to cancel the pending email change?">
                                <div class="flex items-center gap-x-2">
                                    <span wire:loading.remove wire:target="cancelPendingEmail">
                                        {{ __('Cancel Email Change') }}
                                    </span>
                                    <span wire:loading wire:target="cancelPendingEmail">
                                        {{ __('Cancelling...') }}
                                    </span>
                                </div>
                            </x-filament::button>
                        </div>
                    </div>
                @endif
            </x-filament-forms::field-wrapper>

            <!-- Country and ISO2 Code -->
            <div class="grid grid-cols-3 gap-4">
                <div class="col-span-2">
                    <x-filament-forms::field-wrapper id="country_id" statePath="country_id" label="{{ __('Country') }}">
                        <x-filament::input.wrapper class="overflow-hidden">
                            <select id="country_id" wire:model.live="state.country_id"
                                class="w-full border rounded-lg dark:bg-black dark:text-white"
                                {{ isset($this->user->country_id) && !empty($this->user->country_id) ? 'disabled' : '' }}>
                                <option value="">Select a country</option>
                                @foreach(\App\Models\Country::orderBy('name')->get() as $country)
                                    <option value="{{ $country->id }}" @if(isset($this->user->country_id) && $this->user->country_id == $country->id) selected @endif>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </x-filament::input.wrapper>
                        @if(isset($this->user->country_id) && !empty($this->user->country_id))
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Country can only be set once and cannot be changed.</p>
                        @else
                            <p class="text-sm text-yellow-600 dark:text-yellow-400 mt-1 font-medium">⚠️ Please choose carefully! Your country selection can only be made once and cannot be changed later.</p>
                        @endif
                    </x-filament-forms::field-wrapper>
                </div>
                <div class="col-span-1">
                    <x-filament-forms::field-wrapper id="country_code" label="{{ __('Country Code') }}">
                        <x-filament::input.wrapper class="overflow-hidden">
                            @php
                                $countryIso2 = '';
                                if(!empty($this->state['country_id'])) {
                                    $country = \App\Models\Country::find($this->state['country_id']);
                                    if($country) {
                                        $countryIso2 = $country->iso2;
                                    }
                                }
                            @endphp
                            <x-filament::input
                                id="country_code"
                                type="text"
                                value="{{ $countryIso2 }}"
                                disabled
                            />
                        </x-filament::input.wrapper>
                    </x-filament-forms::field-wrapper>
                </div>
            </div>

            <!-- Main Save Button (hidden when photo preview is active) -->
            <div class="text-left" id="main-save-button">
                @if(empty($this->user->country_id) && !empty($this->state['country_id']))
                    <x-filament::button
                        type="button"
                        wire:click="updateProfileInformation"
                        wire:target="updateProfileInformation"
                        wire:loading.attr="disabled"
                        wire:confirm="Important: You are setting your country to '{{ \App\Models\Country::find($this->state['country_id'])->name ?? 'Unknown' }}'. This is a ONE-TIME selection and cannot be changed later. Are you certain you want to proceed?">

                        <div class="flex items-center gap-x-2">
                            <x-filament::loading-indicator class="h-4 w-4" wire:loading wire:target="updateProfileInformation" />
                            <span wire:loading.remove wire:target="updateProfileInformation">
                                {{ __('filament-companies::default.buttons.save') }}
                            </span>
                            <span wire:loading wire:target="updateProfileInformation">
                                {{ __('Saving...') }}
                            </span>
                        </div>
                    </x-filament::button>
                @else
                    <x-filament::button
                        type="submit"
                        wire:loading.attr="disabled">

                        <div class="flex items-center gap-x-2">
                            <x-filament::loading-indicator class="h-4 w-4" wire:loading wire:target="updateProfileInformation" />
                            <span wire:loading.remove wire:target="updateProfileInformation">
                                {{ __('filament-companies::default.buttons.save') }}
                            </span>
                            <span wire:loading wire:target="updateProfileInformation">
                                {{ __('Saving...') }}
                            </span>
                        </div>
                    </x-filament::button>
                @endif
            </div>
        </x-filament-panels::form>
    </x-filament::section>
</x-filament-companies::grid-section>
