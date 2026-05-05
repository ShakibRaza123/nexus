/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans:    ['DM Sans', 'sans-serif'],
                display: ['Sora', 'sans-serif'],
                mono:    ['JetBrains Mono', 'monospace'],
            },
            colors: {
                brand: {
                    50:  '#eef2ff',
                    100: '#e0e7ff',
                    500: '#6366f1',
                    600: '#4f46e5',
                    700: '#4338ca',
                    900: '#1e1b4b',
                },
                slate: {
                    850: '#1a2236',
                    950: '#0d1117',
                },
            },
            boxShadow: {
                card: '0 1px 3px rgba(0,0,0,.08), 0 8px 24px rgba(0,0,0,.04)',
                glow: '0 0 0 3px rgba(99,102,241,.35)',
            },
        },
    },
    plugins: [],
};
