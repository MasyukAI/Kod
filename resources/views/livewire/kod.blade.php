<div class="text-center">
    <div class="mb-5">
        <img src="{{ asset('images/logo.svg') }}" alt="KOD" class="m-auto max-w-40 sm:max-w-52"/>
    </div>
    <div>
        <form wire:submit="search">
            <label for="code">
                <input x-data="{ inputText: $wire.code, isFocused: true }"
                       @blur="isFocused = false"
                       @focus="isFocused = true"
                       @input="inputText = inputText.trim().toUpperCase();"
                       x-bind:class="{ 'lost-focus': !isFocused }"
                       x-model="inputText"
                       wire:model="code"
                       name="kod"
                       class="overflow-hidden w-[90%] sm:w-full py-3 px-7 border bg-[#202124] hover:bg-[#303134] border-solid border-[#5f6368] rounded-full text-2xl sm:text-4xl placeholder:text-2xl sm:placeholder:text-4xl placeholder:text-center placeholder:text-[#9ca3af] placeholder-shown:text-left font-bold text-center outline-none hover:outline-none hover:border-none"
                       autocapitalize="on"
                       autocomplete="off"
                       autocorrect="off"
                       autofocus
                       title="kod"
                       rows="1"
                       spellcheck="false"
                       placeholder="enter kod"
                       maxlength="17"
                       enterkeyhint="go"
                       aria-label="kod"
                       aria-autocomplete="both"
                       aria-expanded="false"
                       aria-haspopup="false"
                       type="search"
                />
            </label>
            <div>
                @error('code') <span class="error">{{ $message }}</span> @enderror
            </div>
        </form>
    </div>
    <x-filament::modal displayClasses="$wire.displayClasses" id="message-dialog">
        {{ $message }}
    </x-filament::modal>
    <x-filament-actions::modals />
</div>
