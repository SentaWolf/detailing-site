// import { defineConfig } from "vite";
// import autoprefixer from "autoprefixer";
// import { fileURLToPath, URL } from "node:url";

// export default defineConfig({
//   base: "/detailing-site/",
//   css: {
//     postcss: {
//       plugins: [autoprefixer()],
//     },
//   },
//   resolve: {
//     alias: {
//       // 2. Говорим Vite, что символ @ — это ссылка на папку ./src
//       "@": fileURLToPath(new URL("./src", import.meta.url)),
//     },
//   },
//   server: {
//     host: "automania.local",
//     port: 5173,
//   },
// });


import { defineConfig } from "vite";
import autoprefixer from "autoprefixer";
import { fileURLToPath, URL } from "node:url";

export default defineConfig(({ mode }) => ({
  base: mode === "grav" ? "./" : "/detailing-site/",
  css: {
    postcss: {
      plugins: [autoprefixer()],
    },
  },
  resolve: {
    alias: {
      "@": fileURLToPath(new URL("./src", import.meta.url)),
    },
  },
  build: mode === "grav" ? {
    assetsInlineLimit: 0, // не встраивать мелкие svg в base64, если нужно
    rollupOptions: {
      output: {
        entryFileNames: "js/main.js",
        chunkFileNames: "js/[name].js",
        assetFileNames: (assetInfo) => {
          const name = assetInfo.name || "";
          if (name.endsWith(".css")) return "css/main.css";
          if (/\.(woff2?|ttf|otf|eot)$/.test(name)) {
            // Сохраняем подпапку шрифта (inter, montserrat, russo-one и т.д.)
            const normalized = (assetInfo.originalFileName || "").replace(/\\/g, "/");
            const folder = normalized.split("/fonts/")[1]?.split("/")[0];
            return folder ? `fonts/${folder}/[name][extname]` : "fonts/[name][extname]";
          }
          if (/\.svg$/.test(name)) return "icons/[name][extname]";
          return "images/[name][extname]";
        },
      },
    },
  } : {},
  server: {
    host: "automania.local",
    port: 5173,
  },
}));
