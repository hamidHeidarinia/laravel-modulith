export const locales = ['en', 'fa', 'az', 'tr', 'az-ir'] as const;
export type Locale = (typeof locales)[number];
export const defaultLocale: Locale = 'en';

export interface LocaleMeta {
  /** Name written in the language itself */
  native: string;
  /** Short hint that tells apart the two Azerbaijani variants */
  hint?: string;
  /** Compact label for the language button */
  short: string;
  /** BCP-47 tag used in <html lang> and hreflang */
  hreflang: string;
  dir: 'ltr' | 'rtl';
  /** Open Graph locale */
  og: string;
}

export const localeMeta: Record<Locale, LocaleMeta> = {
  en: { native: 'English', short: 'EN', hreflang: 'en', dir: 'ltr', og: 'en_US' },
  fa: { native: 'فارسی', short: 'FA', hreflang: 'fa', dir: 'rtl', og: 'fa_IR' },
  az: { native: 'Azərbaycanca', hint: 'Azərbaycan', short: 'AZ', hreflang: 'az', dir: 'ltr', og: 'az_AZ' },
  tr: { native: 'Türkçe', hint: 'Türkiye', short: 'TR', hreflang: 'tr', dir: 'ltr', og: 'tr_TR' },
  "az-ir": { native: 'تۆرکجه', hint: 'ایران', short: 'AZ_IR', hreflang: 'az-ir', dir: 'rtl', og: 'az_IR' },
};

export function isLocale(value: unknown): value is Locale {
  return typeof value === 'string' && (locales as readonly string[]).includes(value);
}
