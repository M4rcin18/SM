// tailwind.config.js
import defaultTheme from 'tailwindcss/defaultTheme';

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
                sans: ['Barlow', ...defaultTheme.fontFamily.sans],
                display: ['Barlow Condensed', ...defaultTheme.fontFamily.sans],
            },
            fontWeight: {
                '700': '700',
                '800': '800',
                '900': '900',
            },
            colors: {
                'stal-blue': '#003DA5',
                'stal-gold': '#C9A84C',
            },
        },
    },

    plugins: [],
};
