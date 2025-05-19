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
        
        // Dispatch a custom event that components can listen for
        window.dispatchEvent(new CustomEvent('theme-changed', {
            detail: { theme: localStorage.getItem('theme') }
        }));
    },
});

Alpine.data('themeSwitch', () => ({
    theme: localStorage.getItem('theme') || 'system',
    
    init() {
        // Initialize theme based on the current store value
        this.syncWithStore();
        
        // Add listener for system preference changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
            if (this.theme === 'system') {
                this.$store.theme.setTheme('system');
            }
        });
        
        // Listen for changes in localStorage (from other parts of the app)
        window.addEventListener('storage', (event) => {
            if (event.key === 'theme') {
                this.syncWithStore();
            }
        });
        
        // Listen for custom theme change events
        window.addEventListener('theme-changed', () => {
            this.syncWithStore();
        });
    },
    
    syncWithStore() {
        // Sync with the current theme state in localStorage
        this.theme = localStorage.getItem('theme') || 'system';
    },
    
    setTheme(mode) {
        this.theme = mode;
        this.$store.theme.setTheme(mode);
    }
}));

Livewire.start();
