import formsPlugin from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                heading: ['Playfair Display', 'Georgia', 'serif'],
            },
            colors: {
                brand: {
                    green: '#176543',
                    'green-dark': '#075139',
                    orange: '#e8891b',
                    'orange-dark': '#c97212',
                    charcoal: '#2f3a35',
                    'charcoal-dark': '#252c28',
                    page: '#f2f3f1',
                    ink: '#1b2820',
                },
            },
        },
    },
    plugins: [formsPlugin],
};

