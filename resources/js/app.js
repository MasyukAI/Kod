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

    handleInput: function (event, index) {
        const input = event.target;
        this.focusNextInput(input, input.dataset.focusInputPrev, input.dataset.focusInputNext);
    },

    toggleReadonly: function (input) {
        input.readOnly = !input.readOnly;
        return input;
    },

    focusNextInput: function (el, prevId, nextId) {
        let nextInput = document.getElementById(nextId);
        if (nextId) {
            this.toggleReadonly(nextInput);
            nextInput.focus();
            this.currentId = nextId;
        }
        this.toggleReadonly(el);
    },

    handleClick: function (event) {
        alert('clicked');
    },

    handleTouch: function (event) {
        alert('touched');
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
