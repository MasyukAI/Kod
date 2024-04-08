<div class="text-center">
    <div class="m-auto w-3/5 mb-3" >
        <img src="{{ asset('images/logo.svg') }}" alt="KOD" />
    </div>
    <form wire:submit="search">
        <label>
            <input name="code" class="max-w-96 border bg-[#202124] hover:bg-[#303134] border-solid border-[#5f6368] p-3 px-8 rounded-full text-4xl placeholder:text-4xl placeholder:text-center placeholder:text-[#9ca3af] placeholder-shown:text-left font-bold text-center outline-none hover:outline-none hover:border-none" type="text"
                   x-data="{ inputText: @entangle('code'), isFocused: true }"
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
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif
    </form>
    @error('code') <span>{{ $message }}</span> @enderror
    <x-filament::modal id="msg" class="text-white font-bold text-6xl bg-black">
        {{ $msg }}
    </x-filament::modal>
    <x-filament-actions::modals />

</div>
