@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('meta_description', 'Dashboard admin STIKES Nusantara Medika.')

@section('content')
<section class="bg-light-surface-container-low border-b border-light-outline-variant py-8 md:py-10">
  <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-gutter-md">
      <div>
        <p class="font-label text-label-sm text-light-primary tracking-wide uppercase mb-2" data-design-text-token="label-sm">Portal Admin</p>
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">Dashboard Admin</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant mt-2" data-design-text-token="body-lg">
          Selamat datang, <span class="font-semibold text-light-on-surface">{{ optional(Auth::user())->name ?? 'Admin' }}</span>. Kelola informasi lahan praktik STIKES Nusantara Medika.
        </p>
      </div>
      <div class="flex flex-wrap items-center gap-gutter-sm">
        <a href="{{ route('home') }}#lahan-praktik" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-surface text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
          <span data-design-text-token="label-lg">Lihat Tampilan Lahan Praktik</span>
        </a>
        <a href="{{ route('admin.practice-sites.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:opacity-95 transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
          <span data-design-text-token="label-lg">Tambah Lahan Praktik</span>
        </a>
      </div>
    </div>
  </div>
</section>

<section class="py-8 md:py-10">
  <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl">
    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md mb-8">
      <div class="bg-light-surface border border-light-outline-variant rounded-lg p-gutter-lg shadow-sm">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide" data-design-text-token="label-sm">Total Wahana</p>
            <p class="font-headline text-headline-lg text-light-on-surface mt-2" data-design-text-token="headline-lg">{{ $stats['totalWahana'] ?? 0 }}</p>
          </div>
          <div class="w-10 h-10 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">local_hospital</span>
          </div>
        </div>
      </div>
      <div class="bg-light-surface border border-light-outline-variant rounded-lg p-gutter-lg shadow-sm">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide" data-design-text-token="label-sm">MoU Aktif</p>
            <p class="font-headline text-headline-lg text-light-on-surface mt-2" data-design-text-token="headline-lg">{{ $stats['totalMouAktif'] ?? 0 }}</p>
          </div>
          <div class="w-10 h-10 rounded-md bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified</span>
          </div>
        </div>
      </div>
      <div class="bg-light-surface border border-light-outline-variant rounded-lg p-gutter-lg shadow-sm">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide" data-design-text-token="label-sm">Program Studi</p>
            <p class="font-headline text-headline-lg text-light-on-surface mt-2" data-design-text-token="headline-lg">{{ $stats['totalProdi'] ?? 0 }}</p>
          </div>
          <div class="w-10 h-10 rounded-md bg-light-surface-container-high text-light-on-surface flex items-center justify-center">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
          </div>
        </div>
      </div>
      <div class="bg-light-surface border border-light-outline-variant rounded-lg p-gutter-lg shadow-sm">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide" data-design-text-token="label-sm">Kota/Kabupaten</p>
            <p class="font-headline text-headline-lg text-light-on-surface mt-2" data-design-text-token="headline-lg">{{ $stats['totalKota'] ?? 0 }}</p>
          </div>
          <div class="w-10 h-10 rounded-md bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">location_city</span>
          </div>
        </div>
      </div>
    </div>

    @if (session('status'))
      <div class="mb-6 rounded-md border border-light-outline-variant bg-light-primary-container px-4 py-3 text-light-on-primary-container" role="status">
        <div class="flex items-start gap-3">
          <span class="material-symbols-outlined text-[20px] mt-0.5" aria-hidden="true">check_circle</span>
          <p class="font-body text-body-md" data-design-text-token="body-md">{{ session('status') }}</p>
        </div>
      </div>
    @endif

    @if ($errors->any())
      <div class="mb-6 rounded-md border border-light-error/20 bg-light-error-container px-4 py-3 text-light-on-error-container" role="alert">
        <div class="flex items-start gap-3">
          <span class="material-symbols-outlined text-[20px] mt-0.5" aria-hidden="true">error</span>
          <div class="font-body text-body-md" data-design-text-token="body-md">
            @foreach ($errors->all() as $error)
              <p>{{ $error }}</p>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    @if (!empty($dbWarning))
      <div class="mb-6 rounded-md border border-light-tertiary/20 bg-light-tertiary-container px-4 py-3 text-light-on-tertiary-container" role="alert">
        <div class="flex items-start gap-3">
          <span class="material-symbols-outlined text-[20px] mt-0.5" aria-hidden="true">warning</span>
          <p class="font-body text-body-md" data-design-text-token="body-md">{{ $dbWarning }}</p>
        </div>
      </div>
    @endif

    <!-- Table -->
    <div class="bg-light-surface border border-light-outline-variant rounded-xl shadow-sm overflow-hidden">
      <div class="px-gutter-lg py-5 border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <h2 class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">Data Lahan Praktik</h2>
          <p class="font-body text-body-md text-light-on-surface-variant mt-1" data-design-text-token="body-md">Daftar wahana praktik klinik yang tampil di halaman beranda.</p>
        </div>
        <span class="inline-flex items-center self-start px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">{{ collect($practiceSites ?? [])->count() }} data</span>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full text-left">
          <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
            <tr>
              <th class="px-gutter-lg py-3 font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide">Wahana</th>
              <th class="px-gutter-lg py-3 font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide">Program Studi</th>
              <th class="px-gutter-lg py-3 font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide">Jenis</th>
              <th class="px-gutter-lg py-3 font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide">Kota</th>
              <th class="px-gutter-lg py-3 font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide">Kuota</th>
              <th class="px-gutter-lg py-3 font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide">Periode</th>
              <th class="px-gutter-lg py-3 font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide">Status</th>
              <th class="px-gutter-lg py-3 font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant">
            @forelse (collect($practiceSites ?? []) as $site)
              <tr class="hover:bg-light-surface-container-low/70">
                <td class="px-gutter-lg py-4">
                  <p class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">{{ $site->name }}</p>
                  <p class="font-body text-body-md text-light-on-surface-variant mt-0.5" data-design-text-token="body-md">{{ $site->address }}</p>
                </td>
                <td class="px-gutter-lg py-4 font-body text-body-md text-light-on-surface" data-design-text-token="body-md">{{ $site->study_program }}</td>
                <td class="px-gutter-lg py-4 font-body text-body-md text-light-on-surface" data-design-text-token="body-md">{{ $site->facility_type }}</td>
                <td class="px-gutter-lg py-4 font-body text-body-md text-light-on-surface" data-design-text-token="body-md">{{ $site->city }}</td>
                <td class="px-gutter-lg py-4 font-body text-body-md text-light-on-surface" data-design-text-token="body-md">{{ $site->quota }}</td>
                <td class="px-gutter-lg py-4 font-body text-body-md text-light-on-surface" data-design-text-token="body-md">{{ $site->period_short }}</td>
                <td class="px-gutter-lg py-4">
                  <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm" data-design-text-token="label-sm">{{ $site->mou_status }}</span>
                </td>
                <td class="px-gutter-lg py-4">
                  <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('admin.practice-sites.edit', $site) }}" class="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-md bg-light-surface text-light-primary border border-light-outline-variant font-label text-label-sm hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change" aria-label="Edit {{ $site->name }}">
                      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </a>
                    <form method="POST" action="{{ route('admin.practice-sites.destroy', $site) }}" onsubmit="return confirm(@js('Hapus lahan praktik '.$site->name.'? Tindakan ini tidak dapat dibatalkan.'));">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-md bg-light-error-container text-light-on-error-container border border-light-error/20 font-label text-label-sm hover:opacity-90 transition-colors duration-state-change ease-state-change" aria-label="Hapus {{ $site->name }}">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                        <span>Hapus</span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="px-gutter-lg py-10 text-center">
                  <p class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">Belum ada data lahan praktik.</p>
                  <p class="font-body text-body-md text-light-on-surface-variant mt-1" data-design-text-token="body-md">Jalankan migration dan seeder untuk mengisi data awal.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
@endsection
