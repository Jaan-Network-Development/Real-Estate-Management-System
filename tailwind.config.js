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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                bg: '#F6F7F6',
                card: '#FFFFFF',
                border: '#E3E7E4',
                'border-muted': '#CBD2CD',
                primary: {
                    DEFAULT: '#0B6B4F',
                    tint: '#E8F2EE',
                },
                success: {
                    DEFAULT: '#157347',
                    tint: '#E7F3EC',
                },
                accent: '#C2703F',
                amber: {
                    DEFAULT: '#B4780D',
                    tint: '#FDF3E2',
                },
                error: {
                    DEFAULT: '#B42318',
                    tint: '#FDECEA',
                },
                'text-secondary': '#808B86',
                'text-body': '#4A5450',
                'text-primary': '#0E1512',
                neutral: '#F0F2F1',
                info: '#1D6FA5',
            },
        },
    },

    plugins: [forms],
};
