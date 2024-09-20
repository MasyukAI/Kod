export default () => ({
    init() {
        this.$nextTick(() => {
            this.$refs.inputKod.focus();
        });

        document.querySelectorAll('[contentEditable=true]').forEach((el) => {
            el.addEventListener('input', () => {
                if (el.textContent.trim() === '') {
                    el.classList.add('empty');
                } else {
                    el.classList.remove('empty');
                }
            });

            // Initial check in case the content is already empty
            if (el.textContent.trim() === '') {
                el.classList.add('empty');
            }
        });
    },

    fontSize: 24,
    width: 0,
    maxLines: 2,
    initialFontSize: 24,
    initialLineHeight: 36,
    deleteKey: false,
    prevText: '',

    getCaretPosition(element) {
        const selection = window.getSelection();
        let charIndex = 0;
        let node, range;

        if (selection.rangeCount > 0) {
            range = selection.getRangeAt(0);
            node = range.startContainer;

            while (node !== element && node !== null) {
                if (node.previousSibling) {
                    node = node.previousSibling;
                    charIndex += node.textContent.length;
                } else {
                    node = node.parentNode;
                }
            }
            charIndex += range.startOffset;
        }

        return charIndex;
    },

    setCaretPosition(element, position) {
        let newPosition = Math.max(position - 1, 0);
        const range = document.createRange();
        const selection = window.getSelection();
        let charIndex = 0;
        let nodeStack = [element];
        let node,
            foundStart = false;

        while (!foundStart && nodeStack.length > 0) {
            node = nodeStack.pop();

            if (node.nodeType === Node.TEXT_NODE) {
                let nextCharIndex = charIndex + node.length;

                if (newPosition >= charIndex && newPosition <= nextCharIndex) {
                    range.setStart(node, newPosition - charIndex);
                    range.setEnd(node, newPosition - charIndex);
                    foundStart = true;
                }

                charIndex = nextCharIndex;
            } else {
                let childNodes = node.childNodes;
                for (let i = childNodes.length - 1; i >= 0; i--) {
                    nodeStack.push(childNodes[i]);
                }
            }
        }

        selection.removeAllRanges();
        selection.addRange(range);
    },

    handleInputKod(event) {
        const text = this.$refs.inputKod.innerText;
        const caretPosition = this.getCaretPosition(this.$refs.inputKod);
        const allowedCharacters = /[a-zA-Z0-9~\-._\/@]/;
        const isNotAllowedCharacter = !allowedCharacters.test(event.data);
        const navigationKeys = [
            'Backspace',
            'Enter',
            'ArrowLeft',
            'ArrowRight',
            'ArrowUp',
            'ArrowDown',
            'Home',
            'End',
            'Delete',
            'Tab',
        ];
        const slashCount = (text.match(/\//g) || []).length;
        const isMaxLength = text.length >= 71;
        const atSymbolAlreadyPresent = (text.match(/@/g) || []).length > 1;
        const isAtSymbol = event.data === '@';
        const atSymbolNotAllowed = isAtSymbol && (caretPosition > 1 || atSymbolAlreadyPresent);

        if (isNotAllowedCharacter || atSymbolNotAllowed || (event.data === '/' && slashCount >= 3) || isMaxLength) {
            this.$refs.inputKod.innerText = this.prevText;
            this.setCaretPosition(this.$refs.inputKod, caretPosition);
            return;
        }

        if (!this.deleteKey) {
            let element = this.$refs.inputKod;
            let lineHeight = parseFloat(window.getComputedStyle(element).lineHeight);
            let lines = Math.ceil(element.scrollHeight / lineHeight);

            while (lines > this.maxLines) {
                this.fontSize -= 1;
                element.style.fontSize = this.fontSize + 'px';
                lines = Math.ceil(element.scrollHeight / lineHeight);
            }

            this.$nextTick(() => {
                element.style.lineHeight = this.initialLineHeight - (this.initialFontSize - this.fontSize) * 1.5 + 'px';
            });
        }
        this.$wire.set('inputKod', this.$refs.inputKod.innerText);
    },

    handleTextDeletion() {
        const element = this.$refs.inputKod;
        const lineHeight = parseFloat(window.getComputedStyle(element).lineHeight);
        let lines = Math.ceil(element.scrollHeight / lineHeight);

        // Increment font size while the content still fits within max lines
        while (lines <= this.maxLines && this.fontSize < this.initialFontSize) {
            this.fontSize += 1;
            element.style.fontSize = this.fontSize + 'px';
            lines = Math.ceil(element.scrollHeight / lineHeight);
        }

        // After increasing the font size, check if it now exceeds max lines
        if (lines > this.maxLines) {
            // If it does, reduce the font size back to fit within max lines
            while (lines > this.maxLines && this.fontSize > 0.5) {
                this.fontSize -= 1;
                element.style.fontSize = this.fontSize + 'px';
                lines = Math.ceil(element.scrollHeight / lineHeight);
            }
        }

        // Ensure font size doesn't exceed the initial size
        if (this.fontSize > this.initialFontSize) {
            this.fontSize = this.initialFontSize;
            element.style.fontSize = this.fontSize + 'px';
        }

        // Ensure line height doesn't fall below the initial line height
        if (lineHeight < this.initialLineHeight) {
            this.lineHeight = this.initialLineHeight;
            element.style.lineHeight = this.lineHeight + 'px';
        }

        this.$nextTick(() => {
            element.style.lineHeight = this.initialLineHeight - (this.initialFontSize - this.fontSize) * 1.5 + 'px';
        });
    },

    handleKeydownKod(event) {
        this.prevText = event.target.innerText;
        this.deleteKey = false;

        if (event.key === 'Enter' || event.code === 'Enter' || event.keyCode === 13 || event.which === 13) {
            event.preventDefault();
            this.$wire.call('search');
            return;
        }

        if (
            event.key === 'Delete' ||
            event.code === 'Delete' ||
            event.keyCode === 46 ||
            event.which === 46 ||
            event.key === 'Backspace' ||
            event.code === 'Backspace' ||
            event.keyCode === 8 ||
            event.which === 8
        ) {
            this.deleteKey = true;
            this.handleTextDeletion();
        }
    },
});
