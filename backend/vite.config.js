import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

const isProduction = process.env.APP_ENV === "production";

export default defineConfig({
    base: isProduction
        ? "https://borscht-holidayhub.dc3.lemon-solutions.net/build/"
        : "/build/",
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
