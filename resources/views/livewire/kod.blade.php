<div class="text-center">
    <div class="mb-5">
        <img
            aria-label="KOD"
            src="{{ asset('images/logo.svg') }}"
            alt="KOD"
            class="m-auto max-w-40 sm:max-w-44 md:max-w-48 lg:max-w-52"
        />
    </div>
    <div>
        <form wire:submit="search">
            <label for="code">
                <input
                    x-data="{ inputText: $wire.code, isFocused: true }"
                    @blur="isFocused = false"
                    @focus="isFocused = true"
                    @input="inputText = inputText.trim();"
                    :class="{ 'lost-focus': !isFocused }"
                    x-model="inputText"
                    wire:model="code"
                    class="w-[90%] overflow-hidden rounded-full border border-solid border-[#5f6368] bg-[#202124] px-7 py-3 text-center text-2xl font-bold uppercase outline-none placeholder:text-center placeholder:text-2xl placeholder:lowercase placeholder:text-[#9ca3af] placeholder-shown:text-left hover:border-none hover:bg-[#303134] hover:outline-none sm:w-full sm:text-3xl sm:placeholder:text-3xl md:text-4xl md:placeholder:text-4xl"
                    autocapitalize="on"
                    autocomplete="off"
                    autocorrect="off"
                    autofocus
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
                @error('code')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </form>
    </div>
    <x-filament::modal displayClasses="$wire.displayClasses" id="message-dialog">
        {{ $message }}
    </x-filament::modal>
    <x-filament-actions::modals />
</div>
