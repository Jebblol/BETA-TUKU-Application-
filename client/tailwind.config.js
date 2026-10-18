/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        tuku: {
          forest: '#103D32',
          darkGreen: '#174F40',
          cream: '#F7F3EB',
          offWhite: '#FFFCF6',
          brown: '#79543C',
          sage: '#DCE7D8',
          softGray: '#E8E4DC',
          darkText: '#1A1A1A',
          mutedText: '#62706A',
          terracotta: '#933D29',
        }
      }
    },
  },
  plugins: [],
}

