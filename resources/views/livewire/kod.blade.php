@php
    use Filament\Support\Enums\Alignment;
@endphp

@props([
    'invalid' => false,
])

<div
    x-data="{
        inputText: $wire.codeString,
        isFocused: true,
        displayClasses: 'hidden',
    }"
    @open-modal="displayClasses = 'inline-block'"
    @close-modal="displayClasses = 'hidden'"
>
    <form wire:submit="search">
        <label for="codeString">
            <input
                id="codeString"
                :disabled="displayClasses === 'inline-block'"
                @blur="isFocused = false"
                @focus="isFocused = true"
                @input="inputText = inputText.trim();"
                :class="{ 'lost-focus': !isFocused }"
                x-model="inputText"
                @class([
                    'w-[90%]',
                    'rounded-full',
                    'border',
                    'border-solid',
                    'border-[#5f6368]',
                    'bg-[#202124]',
                    'px-7',
                    'py-3',
                    'text-center',
                    'text-2xl',
                    'font-bold',
                    'outline-none',
                    'placeholder:text-center',
                    'placeholder:text-2xl',
                    'placeholder:lowercase',
                    'placeholder:text-[#9ca3af]',
                    'placeholder-shown:text-left',
                    'hover:border-none',
                    'hover:bg-[#303134]',
                    'hover:outline-none',
                    'sm:w-full',
                    'sm:text-3xl',
                    'sm:placeholder:text-3xl',
                    'md:text-4xl',
                    'md:placeholder:text-4xl',
                    'invalid' => $invalid,
                ])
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
                wire:model.live="codeString"
            />
        </label>
        <div class="mt-3 h-0 select-none text-sm text-orange-700">
            @error('codeString')
                {{ $message }}
            @enderror
        </div>
    </form>
    <div class="animate-infinite mt-3 h-0 animate-pulse select-none text-sm text-[#CCCCCC]">
        @if ($code)
            @if ($code->type === 'url')
                Go to {{ $url }}
            @elseif ($code->type === 'message')
                Display a message
            @endif
        @endif
    </div>

    <x-filament::modal alignment=Alignment::End displayClasses="displayClasses" id="message-dialog">
        @if ($code)
            {{ $code->value }}
        @endif
    </x-filament::modal>
</div>
