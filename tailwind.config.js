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
                sans: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    purple:  '#b591ef',
                    indigo:  '#2d1e69',
                    charcoal:'#262626',
                    bg:      '#f5f6f7',
                },
                pastel: {
                    blue:    '#c5dbff',
                    mint:    '#b8f0d8',
                    peach:   '#ffd6b8',
                    lavender:'#d4c5ff',
                    pink:    '#ffc5d9',
                    yellow:  '#fff3b0',
                },
            },
            borderRadius: {
                '4xl': '2rem',
            },
            boxShadow: {
                'card':  '0 4px 24px rgba(0,0,0,0.06)',
                'modal': '0 20px 60px rgba(0,0,0,0.12)',
                'soft':  '0 2px 12px rgba(0,0,0,0.04)',
            },
        },
    },

    plugins: [forms],
};
