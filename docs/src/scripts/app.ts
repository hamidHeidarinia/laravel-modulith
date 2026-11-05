import Alpine from 'alpinejs';

declare global {
  interface Window {
    Alpine: typeof Alpine;
  }
}

window.Alpine = Alpine;

/* ───────────── Theme (light / dark) ───────────── */
const root = document.documentElement;
const media = window.matchMedia('(prefers-color-scheme: dark)');

function stored(): string | null {
  try {
    return localStorage.getItem('theme');
  } catch {
    return null;
  }
}

Alpine.store('theme', {
  dark: root.classList.contains('dark'),
  toggle() {
    this.dark = !this.dark;
    root.classList.toggle('dark', this.dark);
    try {
      localStorage.setItem('theme', this.dark ? 'dark' : 'light');
    } catch {
      /* storage may be blocked */
    }
  },
});

// Follow the operating system until the visitor makes an explicit choice
media.addEventListener('change', (e) => {
  if (stored()) return;
  root.classList.toggle('dark', e.matches);
  (Alpine.store('theme') as { dark: boolean }).dark = e.matches;
});

/* ───────────── Remember the chosen language ───────────── */
document.addEventListener('click', (event) => {
  const link = (event.target as Element | null)?.closest<HTMLAnchorElement>('a[data-lang]');
  if (!link) return;
  try {
    localStorage.setItem('lang', link.dataset.lang ?? '');
  } catch {
    /* ignore */
  }
});

/* ───────────── Copy to clipboard ───────────── */
Alpine.data('copyButton', () => ({
  copied: false,
  async copy(this: any) {
    const text: string = this.$el.dataset.text ?? '';
    try {
      await navigator.clipboard.writeText(text);
    } catch {
      const area = document.createElement('textarea');
      area.value = text;
      area.setAttribute('readonly', '');
      area.style.position = 'fixed';
      area.style.opacity = '0';
      document.body.appendChild(area);
      area.select();
      try {
        document.execCommand('copy');
      } catch {
        /* nothing else to try */
      }
      area.remove();
    }
    this.copied = true;
    setTimeout(() => (this.copied = false), 1800);
  },
}));

/* ───────────── Command explorer (search + group filter) ───────────── */
interface Item {
  id: string;
  group: string;
  hay: string;
}

Alpine.data('explorer', () => ({
  q: '',
  group: 'all',
  items: [] as Item[],
  template: '{n}',
  init(this: any) {
    this.items = JSON.parse(this.$el.dataset.items ?? '[]');
    this.template = this.$el.dataset.results ?? '{n}';
  },
  get shown(): Set<string> {
    const terms = this.q.toLowerCase().split(/\s+/).filter(Boolean);
    const ids = this.items
      .filter((item: Item) => this.group === 'all' || item.group === this.group)
      .filter((item: Item) => terms.every((term: string) => item.hay.includes(term)))
      .map((item: Item) => item.id);
    return new Set(ids);
  },
  get count(): number {
    return this.shown.size;
  },
  get label(): string {
    return this.template.replace('{n}', String(this.count));
  },
  reset() {
    this.q = '';
    this.group = 'all';
  },
}));

/* ───────────── Highlight the section that is being read ───────────── */
Alpine.data('spy', () => ({
  active: '',
  init(this: any) {
    const links = Array.from<HTMLAnchorElement>(this.$el.querySelectorAll('a[href^="#"]'));
    const targets = links
      .map((a) => document.getElementById(a.getAttribute('href')!.slice(1)))
      .filter((el): el is HTMLElement => !!el);
    if (!('IntersectionObserver' in window)) return;
    const io = new IntersectionObserver(
      (entries) => {
        for (const entry of entries) {
          if (entry.isIntersecting) this.active = entry.target.id;
        }
      },
      { rootMargin: '-30% 0px -62% 0px' },
    );
    targets.forEach((el) => io.observe(el));
  },
}));

Alpine.start();
