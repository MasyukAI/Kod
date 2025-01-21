import '../css/hub.css';

document.addEventListener('livewire:init', () => {
    window.Alpine.store('theme', {
        dark: true,

        init() {
            // Check localStorage for user preference
            let userPreference = localStorage.getItem('theme');

            if (userPreference === 'dark') {
                this.dark = true;
            } else this.dark = userPreference !== 'light';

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
            document.documentElement.classList.toggle('dark', this.dark);
            localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        },
    });
});
