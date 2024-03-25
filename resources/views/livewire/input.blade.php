<div class="text-center">
    <div class="m-auto w-4/5 mb-3" >
        <img src="Kod-02.svg" alt=""/>
    </div>
    <form wire:submit="execute">
        <label>
            <input name="code" class="border max-w-[265px] bg-[#202124] hover:bg-[#303134] border-solid border-[#5f6368] p-3 px-8 rounded-full text-4xl placeholder:text-4xl placeholder:text-center placeholder:text-[#9ca3af] placeholder-shown:text-left font-bold text-center outline-none hover:outline-none hover:border-none" type="text"
                   x-data="{ inputText: @entangle('code'), isFocused: true }"
                   x-on:blur="isFocused = false"
                   x-on:focus="isFocused = true"
                   x-bind:class="{ 'lost-focus': !isFocused }"
                   autocomplete="off"
                   placeholder="enter kod"
                   autofocus
                   maxlength="7"
                   x-model="inputText"
                   @input="inputText = inputText.trim().toUpperCase();"
                   wire:model="code"
            />
        </label>
    </form>
    @error('code') <span>{{ $message }}</span> @enderror
</div>
