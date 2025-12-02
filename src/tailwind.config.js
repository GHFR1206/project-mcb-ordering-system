import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    red: '#DA291C',    // Merah McD
                    yellow: '#FFC72C', // Kuning McD
                    dark: '#27251F',
                    gray: '#f8f9fa',
                }
            },
            animation: {
                'fade-in-up': 'fadeInUp 0.5s ease-out forwards',
                'bounce-icon': 'bounceIcon 0.6s ease-in-out',
            },
            keyframes: {
                fadeInUp: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                bounceIcon: {
                    '0%': { transform: 'scale(1)' },
                    '30%': { transform: 'scale(1.4) rotate(-10deg)', color: '#FFC72C' },
                    '60%': { transform: 'scale(0.9)' },
                    '100%': { transform: 'scale(1)', color: 'white' },
                }
            }
        },
    },

    plugins: [forms],
};


