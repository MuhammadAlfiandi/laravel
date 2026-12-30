    <!-- Admin Navbar Sticky -->
    <header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl min-h-20 py-3 flex flex-wrap items-center justify-between gap-gutter-md">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm shrink-0">
          <div class="w-10 h-10 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">medical_services</span>
          </div>
          <div class="flex flex-col">
            <span class="font-headline text-title-md text-light-on-surface leading-tight" data-design-text-token="title-md">STIKES Nusantara Medika</span>
            <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Portal Admin</span>
          </div>
        </a>

        <div class="flex flex-wrap items-center gap-gutter-sm">
          <span class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
            <span>{{ optional(Auth::user())->name ?? 'Admin' }}</span>
          </span>

          <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-1.5 px-gutter-md py-2.5 rounded-md bg-light-surface text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">open_in_new</span>
            <span data-design-text-token="label-lg">Lihat Website</span>
          </a>

          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex items-center justify-center gap-1.5 px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
              <span data-design-text-token="label-lg">Logout</span>
            </button>
          </form>
        </div>
      </div>
    </header>
