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
            corePlugins: {
                scrollSnapType: true,
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                poppins: ['Poppins', 'sans-serif'],
            },
            colors: {
                terracota: {
                  50:  '#f9f5f4',
                  100: '#f1e6e4',
                  200: '#e0c9c6',
                  300: '#c9a39f',
                  400: '#a8736e',
                  500: '#815650',
                  600: '#6b443f',
                  700: '#573734',
                  800: '#462d2a',
                  900: '#2e1d1c',
                  950: '#1a1010',
                }
            }
        },
    },

    plugins: [forms],
};
