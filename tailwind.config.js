import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    DEFAULT: '#063a68',
                    50: '#eff7ff',
                    100: '#deeeff',
                    200: '#b6deff',
                    300: '#76c5ff',
                    400: '#2ea9ff',
                    500: '#0291f5',
                    600: '#0075d2',
                    700: '#005caa',
                    800: '#004d8c',
                    900: '#063a68',
                    950: '#04284d',
                },
                primary: '#0291f5',
            },
            boxShadow: {
                '2xs': '0 1px 1px 0 rgb(0 0 0 / 0.04)',
                'xs': '0 1px 2px 0 rgb(0 0 0 / 0.05)',
            },
            backdropBlur: {
                'xs': '2px',
            },
        },
    },

    plugins: [forms],
};
