import { getRelativeLocaleUrl } from 'astro:i18n';
import en from './locales/en';
import fa from './locales/fa';
import az from './locales/az';
import tr from './locales/tr';
import azir from './locales/az-ir';
import { defaultLocale, type Locale } from './config';

export type Dict = typeof en;

const dictionaries: Record<Locale, Dict> = { en, fa, az, tr, 'az-ir': azir };

export function useDict(locale: Locale): Dict {
  return dictionaries[locale] ?? dictionaries[defaultLocale];
}

/** Localised URL, e.g. href('fa', 'commands') -> /fa/commands/ */
export function href(locale: Locale, path = ''): string {
  return getRelativeLocaleUrl(locale, path);
}

/** Replace {name} placeholders */
export function fmt(template: string, vars: Record<string, string | number>): string {
  return template.replace(/\{(\w+)\}/g, (_, key) => String(vars[key] ?? ''));
}

/**
 * Minimal inline markup for dictionary strings:
 * `code` becomes <code>. Everything else is HTML-escaped.
 */
export function md(input: string): string {
  const escaped = input.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  return escaped.replace(/`([^`]+)`/g, '<code>$1</code>');
}

const CODE_TOKENS = [
  /module:[a-z-]+\*?/g,
  /--[a-z][a-z-]*/g,
  /\b(?:composer\.json|phpunit\.xml|composer dump-autoload|composer test|composer validate --strict|php -l|token_get_all|StudlyCase|PSR-4)\b/g,
  /\b[A-Z][A-Za-z]+(?:::[A-Za-z]+\(\))/g,
  /\{\{ ?[A-Za-z-]+ ?\}\}/g,
  /(?:stubs|docs|database|src)\/[A-Za-z/*.-]+/g,
  /\b(?:[A-Z][a-z]+){2,}\b/g,
];

/**
 * Wraps technical tokens (commands, options, file paths, class names) of a plain
 * sentence in <code>, so translators never have to write markup.
 */
export function rich(input: string): string {
  const escaped = input.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  // collect all matches, then wrap non-overlapping ones left-to-right
  const spans: Array<[number, number]> = [];
  for (const re of CODE_TOKENS) {
    for (const m of escaped.matchAll(new RegExp(re.source, re.flags))) {
      const start = m.index ?? 0;
      const end = start + m[0].length;
      if (!spans.some(([s, e]) => start < e && end > s)) spans.push([start, end]);
    }
  }
  spans.sort((a, b) => a[0] - b[0]);
  let out = '';
  let cursor = 0;
  for (const [s, e] of spans) {
    out += escaped.slice(cursor, s) + '<code dir="ltr">' + escaped.slice(s, e) + '</code>';
    cursor = e;
  }
  return out + escaped.slice(cursor);
}
