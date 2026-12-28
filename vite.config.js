import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { bunny } from "laravel-vite-plugin/fonts";
import tailwindcss from "@tailwindcss/vite";
import inertia from "@inertiajs/vite";
import vue from "@vitejs/plugin-vue";

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
            fonts: [
                bunny("Instrument Sans", {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        vue(),
        tailwindcss(),
        inertia(),
    ],
    server: {
        host: "0.0.0.0",
        port: 5173,
        strictPort: true,

        cors: {
                    origin: 'http://127.0.0.1:8000',

        },

        hmr: {
            host: "localhost",
        },
    },
});
