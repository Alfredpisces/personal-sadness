/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/views/**/*.blade.php",
    "./resources/js/**/*.js",
    "./node_modules/daisyui/dist/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        cafeease: {
          50: '#f9f7f5',
          100: '#f5f1ed',
          200: '#e8e0d8',
          300: '#d4b5a0',
          400: '#c4a57b',
          500: '#a8905c',
          600: '#8b6f47',
          700: '#6b5636',
          800: '#4a3c29',
          900: '#2c2418',
        },
      },
      fontFamily: {
        poppins: ['Poppins', 'sans-serif'],
      },
    },
  },
  plugins: [require("daisyui")],
  daisyui: {
    themes: [
      {
        cafeease: {
          primary: "#c4a57b",
          secondary: "#8b6f47",
          accent: "#ff9800",
          neutral: "#2c2c2c",
          "base-100": "#ffffff",
          "base-200": "#f9f9f9",
          "base-300": "#f0f0f0",
          "info": "#2196f3",
          "success": "#4caf50",
          "warning": "#ff9800",
          "error": "#f44336",
        },
      },
    ],
  },
}
