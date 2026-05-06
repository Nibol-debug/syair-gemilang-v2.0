/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./app/Views/**/*.php",
    "./app/Modules/**/*.php", 
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
}