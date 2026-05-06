import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
  plugins: [tailwindcss()],
  build: {
    outDir: 'public/assets',
    emptyOutDir: true,
    rollupOptions: {
      input: 'resources/js/app.js' // entry point
    }
  }
})