<div class="inputKod-container">
    <template x-if="$wire.inputType === 'kod'">
        <div
            {{-- x-init=" --}}
            {{-- $nextTick(() => { --}}
            {{-- $refs.inputKod.focus() --}}
            {{-- }) --}}
            {{-- " --}}
        ></div>
    </template>
    <form wire:submit.prevent="search">
        <label for="inputKod">
            <div
                x-data="{
                    width: 200,
                    height: 0,
                    fontSize: 24,
                    maxLines: 2,
                    checkLines() {
                        this.$nextTick(() => {
                            let element = this.$refs.inputKod
                            let lineHeight = parseFloat(
                                window.getComputedStyle(element).lineHeight,
                            )
                            let lines = Math.ceil(element.scrollHeight / lineHeight)

                            if (lines > this.maxLines) {
                                // Reduce font size until the text fits within the allowed lines
                                while (lines > this.maxLines && this.fontSize > 0.5) {
                                    this.fontSize -= 1
                                    element.style.fontSize = this.fontSize + 'px'
                                    lines = Math.ceil(element.scrollHeight / lineHeight)
                                }
                            }
                        })
                    },
                }"
                @input="checkLines()"
                x-resize.document="width = $width - 112; height = $height"
                x-bind:style="{
                    width: width + 'px',
                }"
                style="line-height: 1.5; white-space: pre-wrap; overflow-wrap: break-word; font-size: 24px"
                @class([
                    'w-full',
                    //                    'text-3xl',
                    //                    'max-w-[80dvw]',
                    'break-words',
                    //                    'overflow-hidden',
                    //                    'w-auto',
                    //                    'bg-black',
                    'font-inter',
                    //                    'py-3',
                    'border-none',
                    //                    'text-center',
                    //                    'font-bold',
                    'outline-none',
                    //                    'text-[#9ca3af]',
                    //                    'overflow-hidden',
                    //                    'resize-none',
                    //                    'max-h-[4.5rem]',
                    //                    'border',
                    //                    'border-gray-600',
                    //                    'rounded-md',
                    //                    'leading-tight',
                ])
                x-ref="inputKod"
                x-model="inputKod"
                id="inputKod"
                contenteditable="true"
                @keydown="handleKeydownKod($event)"
                {{-- @input="handleInputKod($event)" --}}
                autocomplete="off"
                autocorrect="off"
                spellcheck="false"
                placeholder="enter kod"
                aria-label="K0D"
                aria-autocomplete="both"
                aria-expanded="false"
                autofill="off"
                aria-haspopup="false"
            ></div>
        </label>
    </form>
</div>
