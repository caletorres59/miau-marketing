/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './**/*.php',
        './assets/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                'mm-bg':       '#080808',
                'mm-surface':  '#111111',
                'mm-border':   '#1e1e1e',
                'mm-accent':   '#C8FF00',
                'mm-accent-2': '#7B2FFF',
                'mm-text':     '#F5F5F5',
                'mm-muted':    '#888888',
            },
            fontFamily: {
                display: ['Syne', 'sans-serif'],
                sans:    ['Inter', 'sans-serif'],
                mono:    ['JetBrains Mono', 'monospace'],
            },
            maxWidth: {
                container: '1280px',
            },
            fontSize: {
                'display-xl': ['clamp(3rem, 8vw, 7rem)', { lineHeight: '1.05', letterSpacing: '-0.03em' }],
                'display-lg': ['clamp(2.5rem, 6vw, 5rem)', { lineHeight: '1.1',  letterSpacing: '-0.02em' }],
                'display-md': ['clamp(2rem, 4vw, 3.5rem)', { lineHeight: '1.15', letterSpacing: '-0.02em' }],
            },
            transitionTimingFunction: {
                'expo-out': 'cubic-bezier(0.16, 1, 0.3, 1)',
            },
        },
    },
    plugins: [],
};
