import '../css/hub.css';
import { Alpine, Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm';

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
            // Handle system preference
            this.dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        }

        this.updateDOM();

        // Listen for changes in localStorage (e.g., from other tabs)
        window.addEventListener('storage', (event) => {
            if (event.key === 'theme') {
                if (event.newValue === 'system') {
                    this.dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                } else {
                    this.dark = event.newValue === 'dark';
                }
                this.updateDOM();
            }
        });

        // Listen for system preference changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (localStorage.getItem('theme') === 'system') {
                this.dark = e.matches;
                this.updateDOM();
            }
        });
    },

    toggle() {
        this.dark = !this.dark;
        this.updateDOM();
    },

    setTheme(mode) {
        if (mode === 'system') {
            this.dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            localStorage.setItem('theme', 'system');
        } else {
            this.dark = mode === 'dark';
            localStorage.setItem('theme', mode);
        }
        this.updateDOM();
    },

    updateDOM() {
        // Add/remove the 'dark' class on <html>
        document.documentElement.classList.toggle('dark', this.dark);
        
        // We only store 'dark' or 'light' in localStorage if explicitly set
        // 'system' preference is handled separately
        if (localStorage.getItem('theme') !== 'system') {
            localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        }
    },
});

Alpine.data('themeSwitch', () => ({
    theme: localStorage.getItem('theme') || 'system',
    
    init() {
        // Add listener for system preference changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
            if (this.theme === 'system') {
                this.$store.theme.setTheme('system');
            }
        });
    },
    
    setTheme(mode) {
        this.theme = mode;
        this.$store.theme.setTheme(mode);
    }
}));

Livewire.start();
