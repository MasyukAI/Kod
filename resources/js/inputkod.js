export default () => ({
    init() {
        this.$nextTick(() => {
            this.$refs.inputKod.focus();
        });
    },

    fontSize: 24,
    width: 0,
    maxLines: 2,
    initialFontSize: 24,
    initialLineHeight: 36,
    deleteKey: false,

    handleInputKod(event) {
        console.log(event.inputType);
        let text = this.$refs.inputKod.innerText;

        // Prevent triggering the 'Enter' key for a search request
        if (text.includes('\n')) {
            this.$refs.inputKod.innerText = text.replace(/\n/g, ''); // Remove newlines if any were inserted
            this.$wire.call('search');
            return;
        }

        this.deleteKey = false;
        let isMaxLength = text.length >= 71;

        // Define allowed characters
        let allowedCharacters = /[a-zA-Z0-9~\-._\/]/;
        let slashCount = (text.match(/\//g) || []).length;

        // Prevent entering more than 2 forward slashes
        if (slashCount > 2) {
            this.$refs.inputKod.innerText = text.substring(0, text.lastIndexOf('/'));
            return;
        }

        // Restrict the length of the input
        if (isMaxLength) {
            this.$refs.inputKod.innerText = text.substring(0, 71); // Trim text to the allowed maximum length
            return;
        }

        // Handle allowed character check
        if (!allowedCharacters.test(event.data)) {
            this.$refs.inputKod.innerText = text.replace(event.data, ''); // Remove disallowed characters
            return;
        }

        // If deletion happens, trigger deletion handling
        if (event.inputType === 'deleteContentBackward' || event.inputType === 'deleteContentForward') {
            this.deleteKey = true;
            this.handleTextDeletion();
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
                element.style.lineHeight = this.initialLineHeight + 'px';
            });
        }
        this.$wire.set('inputKod', this.$refs.inputKod.innerText);
    },

    handleTextDeletion() {
        let element = this.$refs.inputKod;
        let lineHeight = parseFloat(window.getComputedStyle(element).lineHeight);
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
            element.style.lineHeight = this.initialLineHeight + 'px';
        });
    },

    handleKeydownKod(event) {
        console.log(event.key);
        if (event.key === 'Enter') {
            alert('enter');
            event.preventDefault();
            this.$wire.call('search');
            return;
        }

        alert('continue');

        this.deleteKey = false;
        let text = this.$refs.inputKod.innerText;
        let isMaxLength = text.length >= 71;

        // Define allowed characters and navigation keys
        let allowedKeys, navigationKeys;
        allowedKeys = /[a-zA-Z0-9~\-._\/]/;
        navigationKeys = [
            'Backspace',
            'Enter',
            'ArrowLeft',
            'ArrowRight',
            'ArrowUp',
            'ArrowDown',
            'Home',
            'End',
            'Delete',
            'Tab', // Allow Tab for shifting focus
        ];

        // Count the number of slashes in the current text
        let slashCount = (text.match(/\//g) || []).length;

        // Prevent entering more than 2 forward slashes
        if (event.key === '/' && slashCount >= 2) {
            event.preventDefault();
            return;
        }

        if (isMaxLength && !navigationKeys.includes(event.key)) {
            event.preventDefault();
            return;
        }

        // Check if the pressed key is an allowed character or a navigation key
        if (!allowedKeys.test(event.key) && !navigationKeys.includes(event.key)) {
            alert('unallowed');
            event.preventDefault(); // Ignore non-allowed keys
            return;
        }

        if (event.key === 'Delete' || event.key === 46 || event.key === 'Backspace' || event.key === 8) {
            alert('delete');
            this.deleteKey = true;
            this.handleTextDeletion();
        }
    },
});
