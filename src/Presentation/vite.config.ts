import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import { resolve } from 'path';

export default defineConfig({
  appType: 'custom', // no index.html
  plugins: [vue()],
  build: {
    outDir: 'dist',
    rollupOptions: {
      input: {
        'main-counter': resolve(__dirname, 'src/main/counter.ts'),
      },
      output: {
        entryFileNames: 'assets/[name].js',
        chunkFileNames: 'assets/[name].js',
        assetFileNames: 'assets/[name].[ext]',
      },
    },
  },
});
