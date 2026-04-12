/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./app/Livewire/**/*.php", // Ensures classes in Livewire PHP files are caught
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}