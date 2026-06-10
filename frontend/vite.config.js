import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

// Proxy /api → Apache/XAMPP.
// Placez le projet dans C:\xampp\htdocs\devis_sites\ (symlink ou copie)
// pour que l'URL http://localhost/devis_sites/api/... fonctionne.
// Ajustez rewrite() si votre dossier Apache diffère.
// Préfixe Apache - Alias défini dans httpd.conf
const APACHE_ROOT = '/devis_sites.com';

// Supprime http://localhost[/port]/devis_sites.com des headers Location
// pour que les redirects 301/302 d'Apache restent sur le serveur Vite.
const stripApachePrefix = (proxy) => {
  proxy.on('proxyRes', (proxyRes) => {
    const loc = proxyRes.headers['location'];
    if (loc) {
      proxyRes.headers['location'] = loc.replace(
        /https?:\/\/[^/]+(:\d+)?\/devis_sites\.com/,
        '',
      );
    }
  });
};

export default defineConfig({
  plugins: [react()],
  server: {
    host: '0.0.0.0',
    port: 5173,
    proxy: {
      // API PHP (sauvegarde progressive, finalisation)
      '/api': {
        target: 'http://localhost',
        changeOrigin: true,
        rewrite: (path) => APACHE_ROOT + path,
        configure: stripApachePrefix,
      },
      // Dashboard admin PHP - sessions + exports PDF
      '/admin': {
        target: 'http://localhost',
        changeOrigin: true,
        rewrite: (path) => APACHE_ROOT + path,
        configure: stripApachePrefix,
      },
    },
  },
});
