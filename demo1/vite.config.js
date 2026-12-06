import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'

// https://vite.dev/config/
export default defineConfig({
  plugins: [tailwindcss()],
  server: {
    cors: true,
    origin: 'http://localhost:5173',
  },
  build: {
    rollupOptions: {
      input: ['src/style.css'],
      output: {
        entryFileNames: '[name].js',       // Outputs dist/main.js, without a random hash
        chunkFileNames: '[name].js',       // Outputs dist/[name].js for any shared JS chunks
        assetFileNames: '[name][extname]', // Outputs dist/style.css
      },
    },
  },
})
