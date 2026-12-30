<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="@yield('meta_description', 'STIKES Nusantara Medika - Sekolah Tinggi Ilmu Kesehatan yang mencetak tenaga kesehatan profesional dan siap praktik.')">
  <title>@yield('title', 'Beranda') &mdash; {{ config('app.name', 'STIKES Nusantara Medika') }}</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config" data-stitch-original-src="cc8d48483de526ff===../../tailwind.config.js">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'teal-medis': '#0D9488',
        'emerald-aktif': '#10B981',
        'slate-gelap': '#0F172A',
        'abu-lembut': '#F8FAFC',
        'light-primary': '#00685F',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#CCFBF1',
        'light-on-primary-container': '#004D46',
        'light-secondary': '#047857',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#D1FAE5',
        'light-on-secondary-container': '#065F46',
        'light-tertiary': '#924628',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#FFDBCE',
        'light-on-tertiary-container': '#591C02',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#FFFFFF',
        'light-on-background': '#0F172A',
        'light-surface': '#FFFFFF',
        'light-on-surface': '#0F172A',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F8FAFC',
        'light-surface-container': '#F1F5F9',
        'light-surface-container-high': '#E2E8F0',
        'light-surface-container-highest': '#CBD5E1',
        'light-surface-variant': '#E2E8F0',
        'light-on-surface-variant': '#475569',
        'light-outline': '#64748B',
        'light-outline-variant': '#CBD5E1',
        'light-inverse-surface': '#0F172A',
        'light-inverse-on-surface': '#F8FAFC',
        'light-inverse-primary': '#5EEAD4',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '20px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '64px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Radio Canada Big"', 'sans-serif'],
        'headline': ['"Radio Canada Big"', 'sans-serif'],
        'title': ['"Plus Jakarta Sans"', 'sans-serif'],
        'body': ['"Plus Jakarta Sans"', 'sans-serif'],
        'label': ['"Plus Jakarta Sans"', 'sans-serif'],
        'mono': ['"Fira Code"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.75px', fontWeight: '700' }],
        'display-lg-mobile': ['30px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'headline-lg-mobile': ['24px', { lineHeight: '32px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'surface-enter': '250ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }
  </style>
  @stack('styles')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col">
    @section('navbar')
      @include('partials.navbar')
    @show

    <main class="flex-1">
      @yield('content')
    </main>

    @section('footer')
      @include('partials.footer')
    @show
  </div>

  @if (request()->routeIs('home'))
    @include('partials.wahana-modal')
  @endif

  <script src="{{ asset('js/landing.js') }}"></script>
  @stack('scripts')
</body>
</html>
