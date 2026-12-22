const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                brand: {
                    900: '#3D0012',
                    800: '#52001A',
                    700: '#66001F',
                    600: '#7F0A2B',
                    500: '#9A1B3D',
                    100: '#F5D9E0',
                    50: '#FBEFF2',
                },
                cream: {
                    DEFAULT: '#FEFCEF',
                    alt: '#F8F3E2',
                    border: '#E9E0CE',
                    'border-dark': '#D8CBB4',
                },
                ink: {
                    DEFAULT: '#2B1B21',
                    muted: '#6E5A60',
                    light: '#7D6B71',
                },
            },
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Cairo', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [require('@tailwindcss/forms')],
};
