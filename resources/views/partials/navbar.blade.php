<!-- 1. Navbar Sticky -->
    <header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl h-20 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}#beranda" class="flex items-center gap-gutter-sm shrink-0">
          <div class="w-10 h-10 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">medical_services</span>
          </div>
          <div class="flex flex-col">
            <span class="font-headline text-title-md text-light-on-surface leading-tight" data-design-text-token="title-md">STIKES Nusantara Medika</span>
            <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Sekolah Tinggi Ilmu Kesehatan</span>
          </div>
        </a>

        <nav class="hidden lg:flex items-center gap-gutter-lg" aria-label="Navigasi Utama">
          <a href="{{ route('home') }}#beranda" class="font-label text-label-lg text-light-primary hover:text-light-primary transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Beranda</a>
          <a href="{{ route('home') }}#profil" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Profil</a>
          <a href="{{ route('home') }}#program-studi" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Program Studi</a>
          <a href="{{ route('home') }}#lahan-praktik" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Lahan Praktik</a>
          <a href="{{ route('home') }}#fasilitas" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Fasilitas</a>
          <a href="{{ route('home') }}#berita" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Berita</a>
        </nav>

        <div class="flex items-center gap-gutter-sm">
          <!-- COMPONENT: button-with-icon -->
          @auth
            <a href="{{ route('admin.dashboard') }}" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
              <span data-design-text-token="label-lg">Dashboard</span>
            </a>
          @else
            <a href="{{ route('login') }}" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
              <span data-design-text-token="label-lg">Login Admin</span>
            </a>
          @endauth

          <!-- COMPONENT: button-icon -->
          <button id="mobile-menu-toggle" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Buka menu navigasi" aria-expanded="false" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-md bg-light-surface text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
          </button>
        </div>
      </div>

      <!-- Mobile Navigation Drawer -->
      <div id="mobile-menu" class="lg:hidden border-t border-light-outline-variant bg-light-surface px-gutter-md py-gutter-md" hidden>
        <nav class="flex flex-col gap-gutter-sm" aria-label="Navigasi Mobile">
          <a href="{{ route('home') }}#beranda" class="px-gutter-sm py-2 rounded-md font-label text-label-lg text-light-primary bg-light-primary-container" data-design-text-token="label-lg">Beranda</a>
          <a href="{{ route('home') }}#profil" class="px-gutter-sm py-2 rounded-md font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low" data-design-text-token="label-lg">Profil</a>
          <a href="{{ route('home') }}#program-studi" class="px-gutter-sm py-2 rounded-md font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low" data-design-text-token="label-lg">Program Studi</a>
          <a href="{{ route('home') }}#lahan-praktik" class="px-gutter-sm py-2 rounded-md font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low" data-design-text-token="label-lg">Lahan Praktik</a>
          <a href="{{ route('home') }}#fasilitas" class="px-gutter-sm py-2 rounded-md font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low" data-design-text-token="label-lg">Fasilitas</a>
          <a href="{{ route('home') }}#berita" class="px-gutter-sm py-2 rounded-md font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low" data-design-text-token="label-lg">Berita</a>
          @auth
            <a href="{{ route('admin.dashboard') }}" class="mt-2 inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg" data-design-text-token="label-lg">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
              <span>Dashboard Admin</span>
            </a>
          @else
            <a href="{{ route('login') }}" class="mt-2 inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg" data-design-text-token="label-lg">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
              <span>Login Admin</span>
            </a>
          @endauth
        </nav>
      </div>
    </header>
