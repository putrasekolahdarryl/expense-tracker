/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class', // aktifin dark mode manual pakai class
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        neon: '#00fff2',
        darkbg: '#0a0f1f',
        darkcard: '#131a2d',
      },
      boxShadow: {
        neon: '0 0 20px #00fff2',
      },
    },
  },
  plugins: [],
}
