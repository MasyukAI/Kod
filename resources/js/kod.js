import '../css/kod.css';
import { Alpine, Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm';
import inputKod from './inputKod.js';

Alpine.store('theme', {
    dark: true,

    init() {
        // Check localStorage for user preference
        let userPreference = localStorage.getItem('theme');

        if (userPreference === 'dark') {
            this.dark = true;
        } else if (userPreference === 'light') {
            this.dark = false;
        } else {
            // No preference stored, default to light (you can change this if needed)
            this.dark = true;
        }

        this.updateDOM();

        // Listen for changes in localStorage (e.g., from other tabs)
        window.addEventListener('storage', (event) => {
            if (event.key === 'theme') {
                this.dark = event.newValue === 'dark';
                this.updateDOM();
            }
        });
    },

    toggle() {
        this.dark = !this.dark;
        this.updateDOM();
    },

    updateDOM() {
        // Add/remove the 'dark' class on <html>
        document.documentElement.classList.toggle('dark', this.dark);
        // Store user preference in localStorage
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');

        const inputKod = document.getElementById('inputKod');

        this.setCaretToEnd(inputKod);

        inputKod.focus();
    },

    setCaretToEnd(inputKod) {
        const range = document.createRange();
        const selection = window.getSelection();
        range.selectNodeContents(inputKod);
        range.collapse(false); // Move cursor to the end
        selection.removeAllRanges();
        selection.addRange(range);
    },
});

Alpine.data('kod', kodComponent);
Alpine.data('inputKod', inputKod);

Livewire.on('preconnect', preconnect);
Livewire.start();

function kodComponent() {
    return {
        init() {
            this.$nextTick(() => {
                this.$wire.getDisplayMessage();
            });

            // document.addEventListener('visibilitychange', () => this.visibilityPageChange());

            document.addEventListener('clear', () => {
                if (this.inputKod.classList.contains('empty')) {
                    this.inputKod.focus();
                    return;
                }

                this.$wire.set('inputKod', '');

                this.inputKod.textContent = '';
                this.inputKod.classList.add('empty');

                if (this.$wire.inputType !== 'kod') {
                    this.$wire.set('inputType', 'kod');
                }

                this.validPasscode = false;
                this.validPassword = false;

                this.$nextTick(() => {
                    this.inputKod.focus();
                });

                // Update the URL in the browser's address bar
                window.history.replaceState({}, document.title, window.location.origin);
            });

            Livewire.on('invalidPasscode', () => {
                this.invalidPasscode = true;
                this.passcode = [];
                const firstInput = document.getElementById('pin1');
                setTimeout(() => {
                    this.invalidPasscode = false;
                    firstInput.readOnly = false;
                    firstInput.focus();
                }, 500);
            });

            Livewire.on('validPasscode', () => {
                this.validPasscode = true;
                setTimeout(() => {
                    // this.validPasscode = false;
                }, 500);
            });

            Livewire.on('invalidPassword', () => {
                this.invalidPassword = true;
                setTimeout(() => {
                    this.invalidPassword = false;
                    this.inputPassword = '';
                }, 750);
            });

            Livewire.on('validPassword', () => {
                this.invalidPassword = false;
                this.validPassword = true;
                setTimeout(() => {
                    this.validPassword = false;
                }, 500);
            });

            Livewire.on('resetAll', () => {
                this.inputKod.classList.add('empty');
                this.inputKod.textContent = '';
                this.$wire.set('inputKod', '');
                setTimeout(() => {
                    this.$wire.set('inputType', 'kod');
                }, 500);
            });

            let modalTimeout;

            Livewire.on('goToUrl', (data) => {
                window.location.href = data[0];

                modalTimeout = setTimeout(() => {
                    this.$wire.displayActionUnsupported(data[1]);
                }, 2000);

                document.addEventListener('visibilitychange', () => this.handleVisibilityChange(modalTimeout));
            });
        },

        get dark() {
            return Alpine.store('theme').dark; // Access the global Alpine.js store
        },

        inputKod: document.getElementById('inputKod'),

        notFocus: false,

        inputPassword: '',

        validPasscode: false,

        validPassword: false,

        invalidPasscode: false,

        invalidPassword: false,

        displayClasses: 'hidden',

        passcode: [],

        currentId: 'pin1',

        closeModal() {
            this.validPasscode = false;
            this.validPassword = false;
            this.inputKod.focus();
            this.inputKod.textContent = '';
            this.inputKod.classList.add('empty');
            this.$wire.resetAll();
        },

        handleInputPasscode(event, index) {
            const input = event.target;
            this.focusNextInput(input, input.dataset.focusInputPrev, input.dataset.focusInputNext);
        },

        focusNextInput(current, prevId, nextId) {
            const nextInput = document.getElementById(nextId);
            if (nextInput && nextId !== 'pin7') {
                nextInput.readOnly = false;
                nextInput.focus();
                this.currentId = nextId;
                current.readOnly = true;
            } else {
                current.readOnly = true;
                this.$wire.call('handlePasscode', this.passcode);
            }
        },

        handlePassword() {
            this.$wire.call('handlePassword', this.inputPassword);
        },

        handleEvent(event) {
            event.preventDefault();
            if (this.passcode.length === 0) {
                const firstInput = document.getElementById('pin1');
                firstInput.readOnly = false;
                firstInput.blur();
                firstInput.focus();
            } else if (event.target.id !== this.currentId) {
                const currentElement = document.getElementById(this.currentId);
                if (currentElement && !currentElement.contains(document.activeElement)) {
                    currentElement.focus();
                }
            }
        },

        handleKeydown(event, index) {
            if (index === 0) {
                if (this.isDeleteOrBackspaceKey(event)) {
                    event.preventDefault();
                }
            } else {
                if (this.isDeleteOrBackspaceKey(event)) {
                    event.preventDefault();
                    const input = event.target;
                    const prevInput = document.getElementById(input.dataset.focusInputPrev);
                    this.passcode[index - 1] = '';
                    input.readonly = true;
                    prevInput.readOnly = false;
                    prevInput.focus();
                    this.currentId = prevInput.id;
                }
            }
        },

        isDeleteOrBackspaceKey(event) {
            const deleteKeys = ['Delete', 'Backspace'];
            const codes = [46, 8];

            return deleteKeys.includes(event.key) || codes.includes(event.keyCode) || codes.includes(event.which);
        },

        visibilityPageChange: () => {
            if (!document.hidden) {
                this.$dispatch('close-modal', { id: 'action-unsupported' });
            }
        },

        handleVisibilityChange: (modalTimeout) => {
            if (document.hidden) {
                clearTimeout(modalTimeout);
            }
        },
    };
}

function preconnect(url) {
    const preconnectLink = document.createElement('link');
    preconnectLink.setAttribute('rel', 'preconnect');
    preconnectLink.setAttribute('href', url);
    preconnectLink.setAttribute('crossorigin', '');
    document.head.appendChild(preconnectLink);
}
