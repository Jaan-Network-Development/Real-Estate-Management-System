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
                'border-muted': '#64748B',
                primary: {
                    DEFAULT: '#0369A1',
                    tint: '#E0F2FE',
                },
                success: {
                    DEFAULT: '#157347',
                    tint: '#E7F3EC',
                },
                accent: '#C2703F',
                amber: {
                    DEFAULT: '#92580A',
                    tint: '#FDF3E2',
                },
                error: {
                    DEFAULT: '#B42318',
                    tint: '#FDECEA',
                },
                'text-secondary': '#526071',
                'text-body': '#334155',
                'text-primary': '#0E1512',
                neutral: '#E2E8F0',
                info: '#155E8F',
            },
        },
    },

    plugins: [forms],
};
