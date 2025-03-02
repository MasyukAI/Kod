<div class="sm:w-lg md:w-xl lg:w-4xl flex h-[60px] items-center border-none outline-none">
    <form wire:submit.prevent="search">
        @csrf
        <div
            x-data="inputKod"
            x-resize.document="
                if ($width >= 1024) {
                    width = 896
                } else if ($width >= 768) {
                    width = 576
                } else if ($width >= 640) {
                    width = 512
                } else {
                    width = $width - 104
                }
            "
            :style="{
                'width': width + 'px',
                'font-size': fontSize + 'px',
            }"
            class="empty whitespace-pre-wrap leading-6"
            x-ref="inputKod"
            id="inputKod"
            @keydown="handleKeydownKod($event)"
            @input="handleInputKod($event)"
            @paste="handlePasteKod($event)"
            placeholder="enter kod"
            role="textbox"
            dusk="inputKod"
            contenteditable="true"
            wire:ignore
            aria-placeholder="enter kod"
            aria-multiline="true"
            aria-required="true"
            enterkeyhint="Go"
            autocapitalize="none"
            autocomplete="off"
            autocorrect="off"
            spellcheck="false"
            aria-label="input Kod"
            autofill="off"
        ></div>
    </form>
</div>
