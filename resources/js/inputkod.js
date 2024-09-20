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
        console.log('event.key:', event.key);
        console.log('event.code:', event.code);
        if (event.key === 'Enter' || event.code === 'Enter') {
            alert('event.key === Enter'); // work
            event.preventDefault();
            this.$wire.call('search');
            return;
        }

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

        alert('slashCount:', slashCount);

        // Prevent entering more than 2 forward slashes
        if ((event.key === '/' || event.code === 'Slash') && slashCount >= 2) {
            alert('slashCount >= 2');
            event.preventDefault();
            return;
        }

        if (isMaxLength && !navigationKeys.includes(event.key)) {
            alert('isMaxLength && !navigationKeys.includes(event.key)');
            event.preventDefault();
            return;
        }

        // Check if the pressed key is an allowed character or a navigation key
        if (!allowedKeys.test(event.key) && !navigationKeys.includes(event.key)) {
            alert('!allowedKeys.test(event.key) && !navigationKeys.includes(event.key)');
            event.preventDefault(); // Ignore non-allowed keys
            return;
        }

        if (event.key === 'Delete' || event.key === 46 || event.key === 'Backspace' || event.key === 8) {
            alert('event.key === Delete '); // work
            this.deleteKey = true;
            this.handleTextDeletion();
        }
    },
});
