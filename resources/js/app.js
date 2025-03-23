// Alpine.data('searchKod', () => ({
//     init() {},

//     searchKod: '',
//     prevText: '',
//     deleteKey: false,

//     handleInput(event) {
//         let text = event.target.value;

//         const caretPosition = this.getCaretPosition(event);

//         // Validate and filter characters
//         if (this.isNotAllowedCharacter(event.data)) {
//             this.revertToPreviousState(caretPosition);
//         }
//     },

//     revertToPreviousState(caretPosition) {
//         this.$refs.searchKod.value = this.prevText;
//         this.setCaretPosition(this.$refs.searchKod, caretPosition);
//     },

//     handleKeydown(event) {
//         this.prevText = event.target.value;
//         this.deleteKey = false;

//         // Doesn't work on android hence a workaround inside handleInputKod
//         if (this.isNotAllowedCharacter(event.key)) {
//             event.preventDefault();
//             return;
//         }

//         // Check if the key is Enter
//         if (this.isEnterKey(event)) {
//             event.preventDefault();
//             this.$wire.call('search');
//             return;
//         }

//         // Check if the key is Delete or Backspace
//         if (this.isDeleteOrBackspaceKey(event)) {
//             this.deleteKey = true;
//         }
//     },

//     handlePasteKod(event) {
//         // Prevent the default paste behavior
//         event.preventDefault();

//         // Get the pasted text from clipboard
//         let pastedText = (event.clipboardData || window.clipboardData).getData('text');

//         // Remove all un allowed characters
//         pastedText = this.removeDisallowedCharacters(pastedText);
//     },

//     removeDisallowedCharacters(text) {
//         const allowedCharacters = /[a-zA-Z0-9~\-._]/g;
//         return text.match(allowedCharacters)?.join('') || '';
//     },

//     isEnterKey(event) {
//         return event.key === 'Enter' || event.code === 'Enter' || event.keyCode === 13 || event.which === 13;
//     },

//     isDeleteOrBackspaceKey(event) {
//         const deleteKeys = ['Delete', 'Backspace'];
//         const codes = [46, 8];

//         return deleteKeys.includes(event.key) || codes.includes(event.keyCode) || codes.includes(event.which);
//     },

//     isNotAllowedCharacter(char) {
//         const allowedCharacters = /[a-zA-Z0-9~\-._]/;
//         return !allowedCharacters.test(char);
//     },

//     getCaretPosition(element) {
//         return element.selectionStart;
//     },

//     setCaretPosition(element, position) {
//         const newPosition = Math.max(0, Math.min(position, element.value.length));

//         // Set the selection range to the specified position.
//         element.setSelectionRange(newPosition, newPosition);

//         // Focus the input to ensure the caret is visible.
//         element.focus();
//     },
// }));
