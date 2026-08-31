/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './index.html',
    './src/**/*.{vue,js,ts,jsx,tsx}',
  ],
  theme: {
    extend: {
      colors: {
        primary:       '#1A2634',
        secondary:     '#203E5F',
        tertiary:      '#EEC550',
        neutral:       '#F1F1F1',
        surface:       '#FAFCD6',
        'on-tertiary': '#F9E3A3',
        border:        '#FFEBBC',
      },
      fontFamily: {
        display: ['Roboto', 'sans-serif'],
        body:    ['Inter', 'sans-serif'],
        label:   ['Poppins', 'sans-serif'],
      },
      fontSize: {
        'h1':         ['3rem',     { lineHeight: '1.2',  letterSpacing: '-0.02em', fontWeight: '700' }],
        'h2':         ['2.25rem',  { lineHeight: '1.25', letterSpacing: '-0.01em', fontWeight: '700' }],
        'h3':         ['1.5rem',   { lineHeight: '1.3',  fontWeight: '700' }],
        'h4':         ['1.25rem',  { lineHeight: '1.4',  fontWeight: '600' }],
        'body-lg':    ['1.125rem', { lineHeight: '1.6',  fontWeight: '400' }],
        'body-md':    ['1rem',     { lineHeight: '1.6',  fontWeight: '400' }],
        'body-sm':    ['0.875rem', { lineHeight: '1.5',  fontWeight: '400' }],
        'label-caps': ['0.75rem',  { lineHeight: '1.4',  letterSpacing: '0.08em', fontWeight: '600' }],
        'label-md':   ['0.875rem', { lineHeight: '1.4',  letterSpacing: '0.02em', fontWeight: '500' }],
      },
      borderRadius: {
        'sm': '4px',
        'md': '8px',
        'lg': '12px',
      },
      borderWidth: {
        '3': '3px',
      },
      width: {
        'sidebar': '240px',
      },
    },
  },
  plugins: [],
}
