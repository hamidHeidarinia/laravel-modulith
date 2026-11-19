import type { Locale } from '../i18n/config';

export const site = {
  name: 'Laravel Modulith',
  version: '0.1.0',
  package: 'hamidheidarinia/laravel-modulith',
  github: 'https://github.com/hamidheidarinia/laravel-modulith',
  packagist: 'https://packagist.org/packages/hamidheidarinia/laravel-modulith',
  composer: 'composer require hamidheidarinia/laravel-modulith',
  license: 'GPL-3.0-or-later',
  /**
   * YouTube video shown on the landing page.
   * Replace `default` with your own video ID (the part after "v=" in the URL).
   * You may also give each language its own video through `byLocale`.
   */
  video: {
    default: 'M7lc1UVf-VE',
    byLocale: {} as Partial<Record<Locale, string>>,
  },
};

export function videoFor(locale: Locale): string {
  return site.video.byLocale[locale] ?? site.video.default;
}
