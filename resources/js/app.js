document.addEventListener('alpine:init', () => {
    Alpine.data('createKod', () => ({
        kod: '',

        affix: 'prefix',

        kodPreview: 'kod',

        sanitizeKod() {
            this.kod = this.kod.replace(/[^A-Za-z0-9~._-]/g, '');
            this.refreshKodPreview();
        },

        refreshKodPreview() {
            this.kodPreview = this.affix === 'prefix' ? 'kod' + this.kod : this.kod + 'kod';
        },

        isProcessing: true,
    }));
    Alpine.data('createSub', () => ({
        kod: '',

        sanitizeKod() {
            this.kod = this.kod.replace(/[^A-Za-z0-9~._-]/g, '');
        },
    }));
    Alpine.data('createAction', () => ({
        urlValue: '',

        sanitizeUrl() {
            // Remove http:// or https:// from the start
            this.urlValue = this.urlValue.replace(/^https?:\/\//, '');
            // Handle protocol-relative URLs (e.g., //example.com)
            this.urlValue = this.urlValue.replace(/^\/\//, '');
            // Remove trailing slashes
            this.urlValue = this.urlValue.replace(/\/+$/, '');
        },
    }));
});
