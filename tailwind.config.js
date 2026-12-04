import colors from 'tailwindcss/colors';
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
                sans: ['Hanken Grotesk', ...defaultTheme.fontFamily.sans],
                display: ['Bricolage Grotesque', ...defaultTheme.fontFamily.sans],
            },
            // Palette reprise de la maquette (docs/maquette).
            colors: {
                forest: { DEFAULT: '#14291D', 2: '#1E3A2A', 3: '#2C4F3B' },
                miel: { DEFAULT: '#F4A100', clair: '#FFC94D', pale: '#FFE9B0' },
                propolis: '#3B2412',
                lichen: '#EDF1E7',
                // Les liens et focus existants (indigo) passent au violet jacaranda.
                indigo: colors.violet,
            },
        },
    },

    plugins: [forms],
};
