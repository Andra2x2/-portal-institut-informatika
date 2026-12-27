
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            // Font utama dan font judul
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                display: ['Georgia', 'Cambria', 'Times New Roman', 'serif'],
            },

            // Ukuran tipografi portal
            fontSize: {
                'display-mobile': [
                    '2.75rem',
                    {
                        lineHeight: '1.08',
                        letterSpacing: '-0.035em',
                        fontWeight: '400',
                    },
                ],
                'display-lg': [
                    '3.5rem',
                    {
                        lineHeight: '1.07',
                        letterSpacing: '-0.035em',
                        fontWeight: '400',
                    },
                ],
                'headline-mobile': [
                    '2rem',
                    {
                        lineHeight: '1.15',
                        letterSpacing: '-0.025em',
                        fontWeight: '400',
                    },
                ],
                'headline-lg': [
                    '2.75rem',
                    {
                        lineHeight: '1.15',
                        letterSpacing: '-0.03em',
                        fontWeight: '400',
                    },
                ],
            },

            // Palet warna Portal Institut Informatika
            colors: {
                primary: '#073B78',
                'on-primary': '#FFFFFF',
                'primary-container': '#164C86',
                'primary-soft': '#DCE8F5',
                'on-primary-soft': '#173D63',

                surface: '#FAFBFC',
                'surface-low': '#F2F5F8',
                'surface-lowest': '#FFFFFF',
                'surface-container': '#EAF0F6',
                'on-surface': '#182230',
                'on-surface-variant': '#64748B',

                outline: '#737782',
                'outline-variant': '#DCE3EA',

                error: '#BA1A1A',
                'error-container': '#FFDAD6',
                'on-error-container': '#93000A',
                'success-container': '#DCFCE7',
                'on-success-container': '#14532D',
                'warning-container': '#FEF3C7',

                tertiary: '#C58B68',
                'tertiary-container': '#FCEDE3',
                'on-tertiary-container': '#603D2B',

                'inverse-surface': '#102A43',
                'inverse-on-surface': '#F7F8FA',
            },
        },
    },

    plugins: [forms],
};