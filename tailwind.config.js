import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'selector',
    content: [
        './vendor/filament/**/*.blade.php',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            boxShadow: {
                'fi-modal': '0 4px 30px rgba(0, 0, 0, 0.1)', // Add custom shadow
            },
            fontFamily: {
                inter: ['Inter', 'sans-serif'],
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },

            animation: {
                'glow-border': 'glow-border 2s linear infinite',
            },
            keyframes: {
                'glow-border': {
                '0%': { borderColor: '#10b981' }, // Vibrant Green (Green 500)
                '50%': { borderColor: '#FFFFFF' }, // White
                '100%': { borderColor: '#10b981' }, // Vibrant Green (Green 500)
                },
            },
        },
    },
    plugins: [
        require('@tailwindcss/typography'), // Add the Typography plugin here
    ],
};
