import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif'],
            },
            colors: {
                desa: {
                    green: '#1B7F47',
                    'green-dark': '#14532D',
                    'green-light': '#E8F5EC',
                    blue: '#1E6FB8',
                    'blue-dark': '#0B3A6B',
                    amber: '#F5B82E',
                },
            },
        },
    },
    plugins: [typography],
};
