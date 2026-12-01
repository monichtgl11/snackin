/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      colors: {
        navy: '#1B3A2A',
        navysoft: '#2C5A42',
        ivory: '#FBFAF5',
        sand: '#EAE2D0',
        sandsoft: '#F5F1E7',
        mblue: '#DCE6D8',
        accent: '#2F6B4F',
        accent2: '#1B3A2A',
        coral: '#4E8A69',
        sun: '#C9A227',
        mint: '#2F8F5B',
        sky: '#0F766E',
        grape: '#80613A',
        rose: '#B4651E',
        ink: '#2F2A23',
      },
      boxShadow: {
        soft: '0 24px 60px -30px rgba(27,58,42,.30)',
        card: '0 2px 14px rgba(27,58,42,.06)',
        lift: '0 20px 44px -24px rgba(27,58,42,.30)',
      },
      borderRadius: {
        '4xl': '1.75rem',
        '5xl': '2.5rem',
      },
    },
  },
  plugins: [],
}
