import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import path from 'path';

export default defineConfig({
  plugins: [react()],
  root: 'frontend',
  build: {
    outDir: path.resolve(__dirname, 'assets/js'),
    emptyOutDir: false,
    rollupOptions: {
      input: path.resolve(__dirname, 'frontend/src/main.tsx'),
      output: {
        entryFileNames: 'gated-video-player.js',
        assetFileNames: (info) => {
          if (info.name?.endsWith('.css')) {
            return 'gated-video-player.css';
          }
          return '[name][extname]';
        },
      },
    },
  },
  resolve: {
    alias: {
      '@': path.resolve(__dirname, 'frontend/src'),
    },
  },
});
