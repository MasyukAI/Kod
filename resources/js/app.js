import './bootstrap';
import '../css/app.css';
import { Alpine, Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm';

Alpine.data('inputData', () => ({
    init() {
        Livewire.on('resetPasscodeValidityAfterDelay', () => {
            this.passcode = [];
            const firstInput = document.getElementById('pin-1');
            firstInput.focus();
            Livewire.getByName('kod')[0].passcodeValidity = true;
            setTimeout(() => {
                document.getElementById('passcode').classList.remove('invalid-passcode');
            }, 500);
            setTimeout(() => {
                document.querySelectorAll('.invalid-pin').forEach((element) => {
                    element.classList.remove('invalid-pin');
                });
            }, 400);
        });
    },

    inputCode: Livewire.getByName('kod')[0].inputCode,

    notFocus: false,

    displayClasses: 'hidden',

    passcode: [],

    currentId: 'pin-1',

    handleInput(event, index) {
        const input = event.target;
        this.focusNextInput(input, input.dataset.focusInputPrev, input.dataset.focusInputNext);
    },

    focusNextInput(el, prevId, nextId) {
        const nextInput = document.getElementById(nextId);
        if (nextInput && nextId !== 'pin-7') {
            nextInput.readOnly = false;
            nextInput.focus();
            this.currentId = nextId;
            el.readOnly = true;
        } else {
            const firstInput = document.getElementById('pin-1');
            firstInput.readOnly = false;
            // firstInput.focus();
            el.readOnly = true;
            Livewire.getByName('kod')[0].handlePasscode(this.passcode);
        }
    },

    handleEvent(event) {
        event.preventDefault();
        if (this.passcode.length === 0) {
            const firstInput = document.getElementById('pin-1');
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

Livewire.start();

// const inputCode = $refs.inputCode;
//
// inputCode.addEventListener('input', function () {
//     const inputValue = this.value.trim();
//     const baseUrl = 'https://abc.com/';
//
//     // Update the URL in the address bar
//     history.replaceState(null, '', baseUrl + inputValue);
// });
