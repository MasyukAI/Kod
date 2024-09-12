import './bootstrap';
import '../css/kod.css';
import { Alpine, Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm';

Alpine.data('kodData', () => ({
    init() {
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
                this.validPasscode = false;
                Livewire.getByName('kod')[0].inputType = 'kod';
                this.inputKod = '';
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
                Livewire.getByName('kod')[0].inputType = 'kod';
            }, 500);
        });
    },

    inputPassword: '',

    validPasscode: false,

    validPassword: false,

    invalidPasscode: false,

    invalidPassword: false,

    // inputKod: Livewire.getByName('kod')[0].inputKod,
    inputKod: '',

    notFocus: false,

    displayClasses: 'hidden',

    passcode: [],

    currentId: 'pin1',

    handleKeydownKod(event) {
        let text = this.$refs.inputKod.innerText;
        let isMaxLength = text.length >= 67;

        // Define allowed characters and navigation keys
        let allowedKeys, navigationKeys, currentContent, currentLength;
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

        if (isMaxLength && !navigationKeys.includes(event.key)) {
            event.preventDefault();
        }

        // Check if the pressed key is an allowed character or a navigation key
        if (!allowedKeys.test(event.key) && !navigationKeys.includes(event.key)) {
            event.preventDefault(); // Ignore non-allowed keys
        }
    },

    handleInputKod($event) {},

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
            Livewire.getByName('kod')[0].handlePasscode(this.passcode);
        }
    },

    handleEvent(event) {
        event.preventDefault();
        if (this.passcode.length === 0) {
            const firstInput = document.getElementById('pin1');
            firstInput.readOnly = false;
            firstInput.focus();
        } else if (event.target.id !== this.currentId) {
            const currentElement = document.getElementById(this.currentId);
            if (currentElement && !currentElement.contains(document.activeElement)) {
                currentElement.focus();
            }
        }
    },

    handleKeydown(event, index) {
        if (this.passcode.length !== 0) {
            if (event.key === 'Delete' || event.key === 46 || event.key === 'Backspace' || event.key === 8) {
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
}));

Livewire.on('prefetch', (url) => {
    const prefetchLink = document.createElement('link');
    prefetchLink.setAttribute('rel', 'prefetch');
    prefetchLink.setAttribute('href', url);
    document.head.appendChild(prefetchLink);
});

Livewire.on('facetime', (url) => {
    window.location.href = url;
});

// Livewire.on('umamiTracker', (kod) => {
//     umami.track('correct-kod', { name: kod, id: 123 });
//     _paq.push(['trackEvent', 'Code Usage', 'Action Triggered', 'Code: ' + kod]);
// });

Livewire.start();
