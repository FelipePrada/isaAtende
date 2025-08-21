import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

const HOST_IP = '127.0.0.1';

export default defineConfig({
  plugins: [
    laravel({
      input: ['resources/css/app.css', 'resources/js/app.js'],
      refresh: true,
    }),
  ],
  server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    hmr: {
      host: HOST_IP,
      port: 5173,
    },
  },
});
