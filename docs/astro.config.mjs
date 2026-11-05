// @ts-check
import { defineConfig } from 'astro/config';

import alpinejs from '@astrojs/alpinejs';

import tailwindcss from '@tailwindcss/vite';

import sitemap from '@astrojs/sitemap';

import icon from 'astro-icon';

// https://astro.build/config
export default defineConfig({
  site: 'https://hamidheidarinia.github.io/laravel-modulith',
  trailingSlash: 'always',
  i18n: {
    defaultLocale: 'en',
    // en = English, fa = Persian, az = Azerbaijani (Latin, Republic of Azerbaijan),
    // tr = Turkish (Türkiye), azb = Azerbaijani Turkic of Iran (Perso-Arabic script, RTL)
    locales: ['en', 'fa', 'az', 'tr', 'az-ir'],
    routing: {
      prefixDefaultLocale: true,
      // src/pages/index.astro handles "/" (browser-language detection)
      redirectToDefaultLocale: false,
    },
  },
  integrations: [
    alpinejs(),
    sitemap({
      i18n: {
        defaultLocale: 'en',
        locales: {
          en: "en-US",
          fa: "fa-IR",
          az: "az-AZ",
          tr: "tr-TR",
          "az-ir": "az-IR",
        },
      },
    }),
    icon()
  ],

  vite: {
    plugins: [tailwindcss()]
  }
});