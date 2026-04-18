/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./resources/**/*.jsx",
  ],
  theme: {
    extend: {
      colors: {
        'myaio': {
          primary: '#1a365d',
          secondary: '#2c5282',
          accent: '#93c5fd',
        },
        surface: {
          base:  "#131327",
          inner: "#18182C",
          hover: "#1B1B2F",
        },
        text: {
          heading: "#FFFFFF",
          item: "#EDEDED",
          muted: "#B0B0B0",
        },
        theme: {
          blue: "#2B82F7",
          pink:  "#E10C9A",
          purple:"#6739D6",
        },
      }
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
} 