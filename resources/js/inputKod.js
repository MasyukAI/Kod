export default () => ({
    init() {
        this.$nextTick(() => {
            const { inputKod, hint } = this.$wire;
            const inputElement = this.$refs.inputKod;

            if (hint === 'Display Message') {
                inputElement.textContent = inputKod;
                inputElement.classList.remove('empty');
            } else if (inputKod !== '') {
                this.$wire.set('submit', true);
                inputElement.textContent = inputKod;
                window.history.replaceState({}, document.title, window.location.origin + '/' + inputKod);
                inputElement.classList.remove('empty');
            }

            this.setCaretToEnd(inputElement);

            inputElement.focus();
        });
    },

    setCaretToEnd(inputElement) {
        const range = document.createRange();
        const selection = window.getSelection();
        range.selectNodeContents(inputElement);
        range.collapse(false); // Move cursor to the end
        selection.removeAllRanges();
        selection.addRange(range);
    },

    fontSize: 24,
    width: 0,
    maxLines: 2,
    initialFontSize: 24,
    initialLineHeight: 36,
    deleteKey: false,
    prevText: '',
    // modal: document.getElementById('message-dialog'),
    //
    // get isOpen() {
    //     return this.modal && this.modal.classList.contains('fi-modal-open');
    // },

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
        let text = this.$refs.inputKod.innerText;
        const caretPosition = this.getCaretPosition(this.$refs.inputKod);

        const atSymbolPosition = text.indexOf('@');

        // If there is an '@' symbol and the caret is before it, revert the input
        if (atSymbolPosition !== -1 && caretPosition <= atSymbolPosition) {
            // Revert to the previous state if trying to input before the '@' symbol
            this.revertToPreviousState(caretPosition);
            return;
        }

        // Validate and filter characters
        if (this.isInvalidInput(event, text, caretPosition)) {
            this.revertToPreviousState(caretPosition);
            return;
        }

        // Validate based on number of slashes
        const slashCount = (text.match(/\//g) || []).length;
        if (!this.validateBySlashCount(slashCount, text)) {
            this.revertToPreviousState(caretPosition);
            return;
        }

        // Handle font size and line height adjustment
        if (!this.deleteKey) {
            this.adjustFontSizeAndLineHeight(this.$refs.inputKod);
        }

        this.$wire.set('inputKod', this.$refs.inputKod.textContent);
    },

    isInvalidInput(event, text, caretPosition) {
        return (
            this.isNotAllowedCharacter(event.data) ||
            this.isAtOrSlashSymbolNotAllowed(event, text, caretPosition) ||
            this.isTooManySlashes(event, text)
        );
    },

    isNotAllowedCharacter(char) {
        const allowedCharacters = /[a-zA-Z0-9~\-._\/@]/;
        return !allowedCharacters.test(char);
    },

    isAtOrSlashSymbolNotAllowed(event, text, caretPosition) {
        const isAtSymbol = event.data === '@';
        const isSlashSymbol = event.data === '/';
        const atSymbolAlreadyPresent = (text.match(/@/g) || []).length > 0;
        const slashSymbolAlreadyPresent = (text.match(/\//g) || []).length > 1;

        // Disallow "@" if:
        // - It's being inserted anywhere other than the beginning (caretPosition > 0)
        // - "/" is already present
        if (isAtSymbol) {
            return (
                caretPosition !== 1 ||
                slashSymbolAlreadyPresent ||
                ((text.match(/\//g) || []).length === 1 && text[3] !== '/')
            );
        }

        // Disallow "/" if "@" is already present
        if (isSlashSymbol) {
            return (atSymbolAlreadyPresent && text[3] !== '/') || (atSymbolAlreadyPresent && slashSymbolAlreadyPresent);
        }

        return false;
    },

    isTooManySlashes(event, text) {
        const slashCount = (text.match(/\//g) || []).length;
        return event.data === '/' && slashCount >= 3;
    },

    removeAtSymbol(text) {
        if (text.startsWith('@')) {
            return text.substring(1);
        }
        return text;
    },

    validateBySlashCount(slashCount, text) {
        const parts = text.split('/');
        const atSymbolAlreadyPresent = (text.match(/@/g) || []).length > 0;

        if (atSymbolAlreadyPresent && slashCount === 1) {
            const firstPartValid = parts[0].length <= 3;
            const secondPartValid = parts[1].length <= 33;
            return firstPartValid && secondPartValid;
        }

        const newtext = this.removeAtSymbol(text);
        const newparts = newtext.split('/');

        if (slashCount === 0 && newtext.length > 33) return false;

        if (slashCount === 1 && !newparts.every((part) => part.length <= 33)) return false;

        if (slashCount === 2) {
            const firstPartValid = newparts[0].length <= 2;
            const secondAndThirdValid = newparts[1].length <= 33 && newparts[2].length <= 33;
            return firstPartValid && secondAndThirdValid;
        }

        return true;
    },

    revertToPreviousState(caretPosition) {
        if (this.prevText.length === 0) {
            this.$refs.inputKod.classList.add('empty');
            this.$refs.inputKod.textContent = '';
            this.$refs.inputKod.focus();
            return;
        }
        this.$refs.inputKod.innerText = this.prevText;
        this.setCaretPosition(this.$refs.inputKod, caretPosition);
    },

    adjustFontSizeAndLineHeight(element) {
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
    },

    handleTextDeletion() {
        const element = this.$refs.inputKod;
        const lineHeight = parseFloat(window.getComputedStyle(element).lineHeight);

        // Helper function to recalculate the number of lines
        const getLineCount = () => Math.ceil(element.scrollHeight / lineHeight);

        let lines = getLineCount();

        // Increment font size while the content still fits within max lines
        while (lines <= this.maxLines && this.fontSize < this.initialFontSize) {
            this.fontSize += 1;
            element.style.fontSize = this.fontSize + 'px';
            lines = getLineCount();
        }

        // Reduce font size if it exceeds max lines
        while (lines > this.maxLines && this.fontSize > 0.5) {
            this.fontSize -= 1;
            element.style.fontSize = this.fontSize + 'px';
            lines = getLineCount();
        }

        // Ensure font size and line height remain within bounds
        this.fontSize = Math.min(this.fontSize, this.initialFontSize);
        element.style.fontSize = this.fontSize + 'px';

        if (lineHeight < this.initialLineHeight) {
            element.style.lineHeight = this.initialLineHeight + 'px';
        }

        this.$nextTick(() => {
            element.style.lineHeight = this.initialLineHeight - (this.initialFontSize - this.fontSize) * 1.5 + 'px';
        });
    },

    handleKeydownKod(event) {
        const isOpen = !!document.querySelector('.fi-modal.displayClasses.fi-modal-open');
        
        if (isOpen) {
            this.$dispatch('close-modal', { id: 'message-dialog' });
            return;
        }

        this.prevText = event.target.innerText;
        this.deleteKey = false;

        // Doesnt work on android hence a workaround inside handleInputKod
        if (this.isNotAllowedCharacter(event.key)) {
            event.preventDefault();
            return;
        }

        // Check if the key is Enter
        if (this.isEnterKey(event)) {
            event.preventDefault();
            this.$wire.call('search');
            return;
        }

        // Check if the key is Delete or Backspace
        if (this.isDeleteOrBackspaceKey(event)) {
            this.deleteKey = true;
            if (this.prevText.length <= 1) {
                if (this.prevText.length === 1) {
                    this.$refs.inputKod.classList.add('empty');
                    this.$refs.inputKod.textContent = '';
                    this.$wire.set('inputKod', '');
                }
                return;
            }
            this.handleTextDeletion();
        }

        this.$refs.inputKod.classList.remove('empty');
    },

    isEnterKey(event) {
        return event.key === 'Enter' || event.code === 'Enter' || event.keyCode === 13 || event.which === 13;
    },

    isDeleteOrBackspaceKey(event) {
        const deleteKeys = ['Delete', 'Backspace'];
        const codes = [46, 8];

        return deleteKeys.includes(event.key) || codes.includes(event.keyCode) || codes.includes(event.which);
    },

    handlePasteKod(event) {
        // Prevent the default paste behavior
        event.preventDefault();

        // Get the pasted text from clipboard
        let pastedText = (event.clipboardData || window.clipboardData).getData('text');

        // Remove all unallowed characters
        pastedText = this.removeDisallowedCharacters(pastedText);

        const atSymbolPosition = pastedText.indexOf('@');

        if (atSymbolPosition !== -1) {
            if (!pastedText.startsWith('@')) {
                this.$nextTick(() => {
                    this.revertToPreviousState(this.getCaretPosition(this.$refs.inputKod));
                });
            }
        }

        // Validate if the pasted text complies with the format
        if (this.validateBySlashCount((pastedText.match(/\//g) || []).length, pastedText)) {
            // If valid, update the content
            this.updateContent(pastedText);
        } else {
            // If invalid, revert to previous state
            this.revertToPreviousState(this.getCaretPosition(this.$refs.inputKod));
        }
    },

    // Helper function to remove disallowed characters
    removeDisallowedCharacters(text) {
        const allowedCharacters = /[a-zA-Z0-9~\-._\/@]/g;
        return text.match(allowedCharacters)?.join('') || '';
    },

    // Helper function to update content
    updateContent(text) {
        // Insert the validated and formatted text into the contentEditable element
        this.$refs.inputKod.innerText = text;

        // Adjust font size and line height after updating content
        this.adjustFontSizeAndLineHeight(this.$refs.inputKod);

        // Set the caret position to the end
        this.setCaretPosition(this.$refs.inputKod, text.length);

        this.$refs.inputKod.classList.remove('empty');

        // Update the wire model with the new content
        this.$wire.set('inputKod', text);
    },
});
