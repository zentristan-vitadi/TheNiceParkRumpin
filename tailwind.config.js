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
            colors: {
                brand: {
                    primary: '#1E6B3B',
                    'primary-dark': '#154D2A',
                    secondary: '#68B647',
                    tertiary: '#E8F3EC',
                    accent: '#F7C61E',
                    'accent-dark': '#E0B010',
                    ink: '#1B2A21',
                    muted: '#5C6B61',
                    border: '#D9E3DC',
                    surface: '#FFFFFF',
                    danger: '#B3261E',
                    dark: '#1B2A21',
                    offwhite: '#FAFBF9',
                },
            },
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
                heading: ['Montserrat', ...defaultTheme.fontFamily.sans],
                montserrat: ['Montserrat', ...defaultTheme.fontFamily.sans],
                poppins: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                'soft-sm': '0 2px 8px -2px rgba(30, 107, 59, 0.06), 0 1px 4px -1px rgba(0, 0, 0, 0.04)',
                'soft': '0 10px 30px -5px rgba(30, 107, 59, 0.08), 0 4px 12px -2px rgba(0, 0, 0, 0.04)',
                'soft-lg': '0 20px 40px -10px rgba(30, 107, 59, 0.12), 0 8px 16px -4px rgba(0, 0, 0, 0.06)',
            },
        },
    },

    plugins: [forms],
};
