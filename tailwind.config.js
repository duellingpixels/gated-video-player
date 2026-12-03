/** @type {import('tailwindcss').Config} */
export default {
  content: ['./frontend/src/**/*.{ts,tsx}'],
  important: '[data-gvp-root]',
  corePlugins: {
    preflight: false,
  },
  theme: {
    extend: {},
  },
  plugins: [],
};
