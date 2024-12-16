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
    },
});
