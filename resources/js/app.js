import './bootstrap';
import '../css/app.css';
import { Alpine, Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm';

Alpine.data('inputCodeData', () => ({
    inputCode: Livewire.getByName('kod')[0].inputCode,
    notFocus: false,
    displayClasses: 'hidden',
}));

Alpine.data('inputPinData', () => ({
    inputPins: [],

    currentId: 'pin-1',

    handleInput(event, index) {
        const input = event.target;
        this.focusNextInput(input, input.dataset.focusInputPrev, input.dataset.focusInputNext);
    },

    toggleReadonly(input) {
        input.readOnly = !input.readOnly;
    },

    focusNextInput(el, prevId, nextId) {
        const nextInput = document.getElementById(nextId);
        if (nextInput) {
            this.toggleReadonly(nextInput);
            nextInput.focus();
            this.currentId = nextId;
        }
        this.toggleReadonly(el);
    },

    handleEvent(event) {
        event.preventDefault();
        if (event.target.id !== this.currentId) {
            const currentElement = document.getElementById(this.currentId);
            if (currentElement && !currentElement.contains(document.activeElement)) {
                currentElement.focus();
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
