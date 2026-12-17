import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    safelist: [
        'bg-gray-900',
        'hover:bg-gray-700',
        'bg-gray-100',
        'hover:bg-gray-200',

        'bg-indigo-600',
        'hover:bg-indigo-700',

        'bg-yellow-500',
        'hover:bg-yellow-600',

        'bg-red-600',
        'hover:bg-red-700',
        'hover:bg-red-500',

        'bg-green-600',
        'hover:bg-green-700',

        'bg-blue-50',
        'bg-blue-100',
        'bg-green-50',
        'bg-green-100',
        'bg-red-50',
        'bg-red-100',
        'bg-yellow-50',

        'text-white',
        'text-gray-700',
        'text-gray-900',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};