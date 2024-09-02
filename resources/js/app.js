document.addEventListener('alpine:init', () => {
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
