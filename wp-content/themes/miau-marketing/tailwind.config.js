/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './**/*.php',
        './assets/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                'mm-bg':       '#FBF7F0',
                'mm-surface':  '#FEFCF8',
                'mm-bg-alt':   '#E8D9C4',
                'mm-bg-dark':  '#1C1510',
                'mm-border':   '#E2D3BC',
                'mm-accent':   '#B8603D',
                'mm-accent-2': '#C4B5D4',
                'mm-wine':     '#5C2433',
                'mm-olive':    '#6B7C4F',
                'mm-text':     '#1C1510',
                'mm-muted':    '#5C4F42',
                'mm-cream':    '#FBF7F0',
                'mm-sand':     '#E8D9C4',
            },
            fontFamily: {
                display: ['Cormorant Garamond', 'Georgia', 'serif'],
                serif:   ['Cormorant Garamond', 'Georgia', 'serif'],
                sans:    ['DM Sans', 'system-ui', 'sans-serif'],
            },
            maxWidth: {
                container: '1280px',
            },
            fontSize: {
                'display-xl': ['clamp(3rem, 7vw, 6.5rem)', { lineHeight: '1.08', letterSpacing: '-0.02em' }],
                'display-lg': ['clamp(2.25rem, 4.5vw, 4rem)', { lineHeight: '1.12', letterSpacing: '-0.02em' }],
                'display-md': ['clamp(1.5rem, 2.5vw, 2.25rem)', { lineHeight: '1.2',  letterSpacing: '-0.01em' }],
            },
            transitionTimingFunction: {
                'editorial': 'cubic-bezier(0.25, 0.46, 0.45, 0.94)',
            },
        },
    },
    plugins: [],
};
