import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import path from 'node:path';

export default defineConfig({
  plugins: [react()],
  resolve: {
    alias: {
      '@': path.resolve(__dirname, 'src'),
      '@shared': path.resolve(__dirname, 'src/shared'),
    },
  },
  server: {
    host: '0.0.0.0',
    allowedHosts: ['.e2b.app', 'localhost'],
    port: 5173,
    strictPort: true,
    proxy: {
      '/api': {
        target: 'http://127.0.0.1:4000',
        changeOrigin: true,
        configure: (proxy, options) => {
          proxy.on('proxyReq', (proxyReq, req, res) => {
            // Add CORS headers to proxied requests
            proxyReq.setHeader('Origin', 'http://localhost:4000');
          });
          proxy.on('proxyRes', (proxyRes, req, res) => {
            // Remove location header to prevent redirect
            delete proxyRes.headers['location'];
          });
          proxy.on('error', (err, req, res) => {
            console.error('Proxy error:', err);
          });
        },
      },
      '/uploads': {
        target: 'http://127.0.0.1:4000',
        changeOrigin: true,
      },
      '/storage': {
        target: 'http://127.0.0.1:4000',
        changeOrigin: true,
      },
      '/images': {
        target: 'http://127.0.0.1:4000',
        changeOrigin: true,
      },
      '/logo.png': {
        target: 'http://127.0.0.1:4000',
        changeOrigin: true,
      },
      '/videos': {
        target: 'http://127.0.0.1:4000',
        changeOrigin: true,
      },
      '/thumbnails': {
        target: 'http://127.0.0.1:4000',
        changeOrigin: true,
      },
      '/sitemap.xml': 'http://127.0.0.1:4000',
      '/robots.txt': 'http://127.0.0.1:4000',
    },
  },
  build: {
    outDir: 'dist',
    sourcemap: false,
    chunkSizeWarningLimit: 900,
    rollupOptions: {
      output: {
        manualChunks: {
          react: ['react', 'react-dom', 'react-router-dom'],
          charts: ['recharts'],
          markdown: ['react-markdown', 'remark-gfm'],
        },
      },
    },
  },
});
