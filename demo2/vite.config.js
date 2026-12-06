import { defineConfig } from "vite";
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        tailwindcss(),
        {
            name: 'php-hmr',
            handleHotUpdate({ file, server }) {
                if (file.endsWith('.php')) {
                    // Re-run Tailwind CSS transformation and reload the PHP page
                    server.ws.send({ type: 'full-reload' });
                }
            },
        },
    ],
    build: {
        manifest: true, // Generates dist/.vite/manifest.json for production
        rollupOptions: {
            input: [
                './src/main.js',
                './src/style.css',
            ],
        },
    },
    server: {
        host: 'localhost',
        port: 5173,
        cors: true, // Allows your PHP server origin to load assets from Vite
    },
});



// Typical content of a manifest.json file
// {
//   "src/main.js": {
//     "file": "assets/main-C4m8vQ9a.js",
//     "src": "src/main.js",
//     "isEntry": true
//   },
//   "src/style.css": {
//     "file": "assets/style-D9x2kL1p.css",
//     "src": "src/style.css",
//     "isEntry": true
//   }
// }