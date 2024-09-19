<div class="inputKod-container w-96">
    {{-- <template x-if="$wire.inputType === 'kod'"> --}}
    {{-- <div --}}
    {{--  --}}
    {{-- x-init=" --}}
    {{--  --}}
    {{-- $nextTick(() => { --}}
    {{--  --}}
    {{-- $refs.inputKod.focus() --}}
    {{--  --}}
    {{-- }) --}}
    {{--  --}}
    {{-- " --}}
    {{-- ></div> --}}
    {{-- </template> --}}
    <form wire:submit.prevent="search">
        <div
            x-data="inputKod"
            x-resize.document="width = 384"
            :style="{
{{-- width: width + 'px', --}}
                'line-height': 1.5,
                 'white-space': 'pre-wrap',
                 'font-size': fontSize + 'px',
            }"
            x-ref="inputKod"
            id="inputKod"
            @input="handleInputKod"
            @keydown="handleKeydownKod($event)"
            placeholder="enter kod"
            role="textbox"
            contenteditable="true"
            wire:ignore
            aria-placeholder="enter kod"
            aria-multiline="true"
            aria-labelledby="inputKod"
            aria-required="true"
            autocomplete="off"
            autocorrect="off"
            spellcheck="false"
            aria-label="inputKod"
            aria-expanded="false"
            autofill="off"
        ></div>
    </form>
</div>
