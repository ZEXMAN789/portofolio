/** @type {import('tailwindcss').Config} */

module.exports = {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],

    theme: {

        extend: {
            fontfamily: {
                'sans': ['Instrument Sans', 'ui-sans-serif', 'system-ui', 'sans-serif', 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji'],
                'thin': ['DM Sans', 'sans-serif', 'thin'],
            },
            backgroundImage: {
                'galaxy': "url('/images/galaxy.jpg')",
            },
            keyframes: {
                'fade-in': {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                'slide-up': {
                    '0%': { opacity: '0', transform: 'translateY(30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                'fade-in': 'fade-in 0.8s ease-out',
                'slide-up': 'slide-up 0.8s ease-out 0.2s both',
            },

        },
    },
    plugins: [
        function ({ addUtilities }) {
            addUtilities({
                '.text-shadow-xl': {
                    'text-shadow': 'var(--text-shadow-xl)',
                },
                '.text-shadow-lg\\/30': {
                    'text-shadow': '0 0 3px rgba(0, 0, 0, 0.3)',
                },
            });
        },
    ],
}
