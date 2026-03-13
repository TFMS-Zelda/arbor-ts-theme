import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import path from 'path'
import liveReload from 'vite-plugin-live-reload'

export default defineConfig({
  plugins: [
    vue(),
    liveReload([
      __dirname + '/views/**/*.twig',
      __dirname + '/**/*.php'
    ])
  ],
  server: {
    port: 5173,
    strictPort: true,
    cors: { origin: '*' },
    hmr: {
      host: 'localhost',
      port: 5173,
      clientPort: 5173,
      protocol: 'ws'
    }
  },
  resolve: {
    alias: {
      '@': path.resolve(__dirname, './src')
    }
  },
  build: {
    manifest: true,
    outDir: 'dist',
    emptyOutDir: true,
    rollupOptions: {
      input: './src/main.ts'
    }
  }
})