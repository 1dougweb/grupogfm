/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './template-parts/**/*.php',
    './assets/js/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        'brand-orange': '#F05C36',
        'brand-blue':   '#F05C36',
        'brand-red':    '#F05C36',
        'brand-black':  '#0A0A0A',
        'brand-gray':   '#F5F5F7',
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      },
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
  ],
};