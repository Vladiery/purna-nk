import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { local } from "laravel-vite-plugin/fonts";
import vue from "@vitejs/plugin-vue";

export default defineConfig({
    plugins: [
        laravel({
            input: "resources/js/app.js",
            refresh: true,
            fonts: [
                local("Figtree", {
                    alias: "sans",
                    variants: [
                        {
                            src: "node_modules/@fontsource-variable/figtree/files/figtree-latin-wght-normal.woff2",
                            weight: "300 900",
                        },
                    ],
                    display: "swap",
                    preload: true,
                    optimizedFallbacks: false,
                    fallbacks: ["ui-sans-serif", "system-ui", "sans-serif"],
                }),
                local("Playfair Display", {
                    alias: "heading",
                    variants: [
                        {
                            src: "node_modules/@fontsource-variable/playfair-display/files/playfair-display-latin-wght-normal.woff2",
                            weight: "400 900",
                        },
                    ],
                    display: "swap",
                    preload: true,
                    optimizedFallbacks: false,
                    fallbacks: ["Georgia", "serif"],
                }),
            ],
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks(id) {
                    if (id.includes('/node_modules/vue/') || id.includes('/node_modules/@vue/')) {
                        return 'vendor-vue';
                    }

                    if (id.includes('/node_modules/@inertiajs/')) {
                        return 'vendor-inertia';
                    }

                    if (
                        id.includes('/node_modules/@lucide/vue/dist/esm/shared/') ||
                        id.includes('/node_modules/@lucide/vue/dist/esm/createLucideIcon')
                    ) {
                        return 'vendor-lucide';
                    }
                },
            },
        },
    },
});
