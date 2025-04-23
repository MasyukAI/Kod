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

        // Validate and filter characters
        if (this.isInvalidInput(event)) {
            this.revertToPreviousState(caretPosition);
            return;
        }

        if (event.data === '/') {
            if (text.match(/\//g).length > 2 || text.includes('//') || text.includes('/ /')) {
                this.revertToPreviousState(caretPosition);
                return;
            } 
            
            if(caretPosition === 1) {
                this.$refs.inputKod.textContent = text + ' ';
                this.setCaretPosition(this.$refs.inputKod, caretPosition + 2);
            } else {
                this.$refs.inputKod.textContent = this.addLeftRightSpacing(text);
                this.setCaretPosition(this.$refs.inputKod, caretPosition + 3);
            } 
            // else {
            //     this.initialLineHeight = 36,
            //     this.initialFontSize = 24;
            //     this.fontSize = 24;
            //     this.handleSlashSpacing(event);
            // }
        }

        // Handle font size and line height adjustment
        if (!this.deleteKey) {
            this.adjustFontSizeAndLineHeight(this.$refs.inputKod);
        }

        this.$wire.set('inputKod', this.$refs.inputKod.textContent);
    },

    addLeftRightSpacing(str) {
        return str.replace(/([^ ])\/([^ ]|$)/g, '$1 / $2')       // no space left and right
                  .replace(/([^ ])\/ /g, '$1 / ')                // no space left
                  .replace(/ \/([^ ])/g, ' / $1');               // no space right
    },

    handleSlashSpacing(event) {
        console.log('[handleSlashSpacing] triggered');
    
        const inputElement = this.$refs.inputKod;
        console.log('[handleSlashSpacing] inputElement:', inputElement);
    
        const caretPos = this.getCaretPosition(inputElement);
        console.log('[handleSlashSpacing] caretPos:', caretPos);
    
        const text = inputElement.innerText;
        console.log('[handleSlashSpacing] text:', JSON.stringify(text));
    
        // Insert spacing and newline
        const before = text.slice(0, caretPos - 1);
        const after = text.slice(caretPos);
        console.log('[handleSlashSpacing] before:', JSON.stringify(before));
        console.log('[handleSlashSpacing] after:', JSON.stringify(after));
    
        const newText = before + ' /\n\n' + after;
        console.log('[handleSlashSpacing] newText:', JSON.stringify(newText));
    
        inputElement.textContent = newText;
        console.log('[handleSlashSpacing] textContent updated');
    
        // Move caret to just after inserted newline
        const newCaretPos = (before + ' /\n\n').length;
        console.log('[handleSlashSpacing] newCaretPos:', newCaretPos);
    
        this.setCaretPosition(inputElement, newCaretPos);
        console.log('[handleSlashSpacing] caret repositioned');

        this.$wire.set('inputKod', this.$refs.inputKod.textContent);
    },

    isInvalidInput(event) {
        return this.isNotAllowedCharacter(event.data);
    },

    isNotAllowedCharacter(char) {
        const allowedCharacters = /[a-zA-Z0-9~\-._\/@]/;
        return !allowedCharacters.test(char);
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

        if(this.prevText.length === 70 && !this.isDeleteOrBackspaceKey(event)){
            event.preventDefault();
            return;
        }

        if(this.isShiftKey(event)){
            event.preventDefault();
            return;
        }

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

    isShiftKey(event) {
        return event.key === 'Shift' || event.keyCode === 16 || event.which === 16;
    },

    isDeleteOrBackspaceKey(event) {
        const deleteKeys = ['Delete', 'Backspace'];
        const codes = [46, 8];

        return deleteKeys.includes(event.key) || codes.includes(event.keyCode) || codes.includes(event.which);
    },

    handlePasteKod(event) {
        event.preventDefault();

        // Get the pasted text from clipboard
        let pastedText = (event.clipboardData || window.clipboardData).getData('text');

        // Remove all disallowed characters
        pastedText = this.removeDisallowedCharacters(pastedText);

        if(pastedText.length <= 70){
            this.updateContent(pastedText);
        } else {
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
