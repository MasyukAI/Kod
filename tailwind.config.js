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
            colors: {
                'kod-bg-dark': '#002921',
                'kod-bg': '#cee0dc',
                'kod-dark' : '#b8ff00',
                'kod' : '#008000',
            },
            boxShadow: {
                'fi-modal': '0 4px 30px rgba(0, 0, 0, 0.1)', // Add custom shadow
                'footer': '0 -2px 10px rgba(0, 0, 0, 0.1)',
            },
            fontFamily: {
                inter: ['Inter', 'sans-serif'],
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            zIndex: {
                '20': '20',
            },
        },
    },
    plugins: [
        require('@tailwindcss/typography'), // Add the Typography plugin here
    ],
};
