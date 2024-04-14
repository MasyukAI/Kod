<div class="items-center justify-center text-center  overscroll-none">
    <div class="mb-5">
        <img src="{{ asset('images/logo.svg') }}" alt="KOD" class="m-auto max-w-52"/>
    </div>
    <div class="mx-25  overscroll-none">
        <form wire:submit="search">
            <label for="code">
                <input x-data="{ inputText: $wire.code, isFocused: true }"
                       name="code"
                       class="w-[90%] sm:w-full py-3 px-7 border bg-[#202124] hover:bg-[#303134] border-solid border-[#5f6368] rounded-full text-2xl sm:text-4xl placeholder:text-2xl sm:placeholder:text-4xl placeholder:text-center placeholder:text-[#9ca3af] placeholder-shown:text-left font-bold text-center outline-none hover:outline-none hover:border-none" type="text"
                       x-on:blur="isFocused = false"
                       x-on:focus="isFocused = true"
                       x-bind:class="{ 'lost-focus': !isFocused }"
                       autocomplete="off"
                       placeholder="enter kod"
                       autofocus
                       maxlength="17"
                       x-model="inputText"
                       @input="inputText = inputText.trim().toUpperCase();"
                       wire:model="code"
                />
            </label>
            <div>
                @error('code') <span class="error">{{ $message }}</span> @enderror
            </div>
        </form>
    </div>
    <x-filament::modal id="msg" class="text-white font-bold text-6xl bg-black">
        {{ $msg }}
    </x-filament::modal>
    <x-filament-actions::modals />
</div>
