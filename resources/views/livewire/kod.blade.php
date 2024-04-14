<div class="text-center">
    <div class="mb-5">
        <img src="{{ asset('images/logo.svg') }}" alt="KOD" class="m-auto max-w-52"/>
    </div>
    <div>
        <form wire:submit="search">
            <label for="code">
                <input x-data="{ inputText: $wire.code, isFocused: true }"
                       name="code"
                       class="overflow-hidden w-[90%] sm:w-full py-3 px-7 border bg-[#202124] hover:bg-[#303134] border-solid border-[#5f6368] rounded-full text-2xl sm:text-4xl placeholder:text-2xl sm:placeholder:text-4xl placeholder:text-center placeholder:text-[#9ca3af] placeholder-shown:text-left font-bold text-center outline-none hover:outline-none hover:border-none" type="text"
                       x-on:blur="isFocused = false"
                       x-on:focus="isFocused = true"
                       x-bind:class="{ 'lost-focus': !isFocused }"
                       autocomplete="off"
                       autocorrect="off"
                       autocapitalize="on"
                       title="enter"
                       value=""
                       rows="1"
                       spellcheck="false"
                       placeholder="enter kod"
                       autofocus
                       maxlength="17"
                       x-model="inputText"
                       @input="inputText = inputText.trim().toUpperCase();"
                       enterkeyhint="enter"
                       wire:model="code"
                       aria-label="Search" aria-autocomplete="both" aria-expanded="false" aria-haspopup="false"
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
