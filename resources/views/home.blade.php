@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'STIKES Nusantara Medika - Mencetak tenaga kesehatan profesional & siap praktik dengan kurikulum berbasis kompetensi klinik dan jejaring rumah sakit mitra.')

@section('content')
<div class="min-h-screen flex flex-col">

    <main class="flex-1">

      <!-- 2. Hero Section -->
      <section id="beranda" class="bg-light-surface-container-low border-b border-light-outline-variant py-12 md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
            <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container">
              <span class="material-symbols-outlined text-label-lg" aria-hidden="true">verified</span>
              <span class="font-label text-label-sm" data-design-text-token="label-sm">Institusi Pendidikan Tinggi Kesehatan Terakreditasi</span>
            </div>

            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance" data-design-text-token="display-lg">
              Mencetak Tenaga Kesehatan Profesional &amp; Siap Praktik
            </h1>

            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty" data-design-text-token="body-lg">
              STIKES Nusantara Medika memadukan kurikulum berbasis kompetensi klinik, laboratorium simulasi berstandar nasional, serta jejaring rumah sakit dan puskesmas mitra di seluruh Indonesia.
            </p>

            <div class="flex flex-wrap items-center gap-gutter-md">
              <!-- COMPONENT: button-primary -->
              <a href="#lahan-praktik" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
                <span data-design-text-token="label-lg">Lihat Lahan Praktik</span>
              </a>

              <!-- COMPONENT: button-secondary -->
              <a href="#program-studi" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-md bg-light-surface text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
                <span data-design-text-token="label-lg">Program Studi</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-6">
            <div class="rounded-xl overflow-hidden border border-light-outline-variant shadow-sm bg-light-surface">
              <img src="{{ asset('images/hero-kampus.jpg') }}" alt="Kampus STIKES Nusantara Medika dan mahasiswa kesehatan" class="w-full h-72 md:h-96 object-cover" data-stitch-original-src="be1a7e20488fd5a5===../../images/hero_kampus.jpg">
            </div>
          </div>
        </div>
      </section>

      <!-- 3. Sambutan Ketua STIKES -->
      <section id="profil" class="bg-light-surface py-12 md:py-section">
        <div class="max-w-5xl mx-auto px-gutter-md md:px-gutter-xl">
          <div class="bg-light-surface-container-low rounded-xl border border-light-outline-variant p-gutter-lg md:p-gutter-xl flex flex-col md:flex-row items-center md:items-start gap-gutter-lg md:gap-gutter-xl">
            <img src="{{ asset('images/content-1.jpg') }}" alt="Dr. Hj. Ratna Kusumawardhani, S.Kep., M.Kes., Ketua STIKES Nusantara Medika" class="w-28 h-28 md:w-36 md:h-36 rounded-full object-cover border-2 border-light-primary shrink-0" data-stitch-original-src="52f2599d52437df4===../../images/ketua_stikes.jpg">
            <div class="flex flex-col gap-gutter-md text-center md:text-left">
              <span class="font-label text-label-sm text-light-primary uppercase tracking-wider" data-design-text-token="label-sm">Sambutan Ketua STIKES</span>
              <blockquote class="font-body text-body-lg text-light-on-surface text-pretty" data-design-text-token="body-lg">
                “Pendidikan kesehatan menuntut keseimbangan antara penguasaan ilmu, keterampilan klinik, dan empati kemanusiaan. Melalui portal akademik dan pemetaan lahan praktik terpadu ini, kami memastikan setiap mahasiswa memperoleh pengalaman praktik lapangan yang terarah dan terbimbing.”
              </blockquote>
              <div class="flex flex-col gap-0.5">
                <p class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Dr. Hj. Ratna Kusumawardhani, S.Kep., M.Kes.</p>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Ketua STIKES Nusantara Medika</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 4. Visi & Misi -->
      <section class="bg-light-surface-container-low border-y border-light-outline-variant py-12 md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-xl">
          <div class="max-w-2xl flex flex-col gap-gutter-sm">
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">Visi &amp; Misi Institusi</h2>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
              Arah pengembangan akademik dan pengabdian masyarakat STIKES Nusantara Medika periode 2025–2030.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
            <article class="bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg md:p-gutter-xl shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center gap-gutter-sm">
                <div class="w-10 h-10 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
                </div>
                <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Visi</h3>
              </div>
              <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
                Menjadi Perguruan Tinggi Kesehatan yang unggul, berintegritas, dan berdaya saing nasional dalam mencetak tenaga keperawatan, kebidanan, dan farmasi yang siap praktik pada tahun 2030.
              </p>
            </article>

            <article class="bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg md:p-gutter-xl shadow-sm flex flex-col gap-gutter-md">
              <div class="flex items-center gap-gutter-sm">
                <div class="w-10 h-10 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">flag</span>
                </div>
                <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Misi</h3>
              </div>
              <ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                <li class="flex items-start gap-gutter-sm">
                  <span class="material-symbols-outlined text-light-primary text-title-md mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                  <span data-design-text-token="body-md">Menyelenggarakan pendidikan tinggi kesehatan berbasis bukti ilmiah dan praktik klinik terstandar.</span>
                </li>
                <li class="flex items-start gap-gutter-sm">
                  <span class="material-symbols-outlined text-light-primary text-title-md mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                  <span data-design-text-token="body-md">Mengembangkan penelitian aplikatif dan pengabdian masyarakat untuk peningkatan derajat kesehatan.</span>
                </li>
                <li class="flex items-start gap-gutter-sm">
                  <span class="material-symbols-outlined text-light-primary text-title-md mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                  <span data-design-text-token="body-md">Memperluas kemitraan strategis dengan rumah sakit, puskesmas, klinik, dan apotek pendidikan.</span>
                </li>
              </ul>
            </article>
          </div>
        </div>
      </section>

      <!-- 5. Program Studi (Grid 4 Kartu) -->
      <section id="program-studi" class="bg-light-surface py-12 md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-xl">
          <div class="max-w-2xl flex flex-col gap-gutter-sm">
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">Program Studi</h2>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
              Empat program studi terakreditasi LAM-PTKes yang dirancang untuk kesiapan kerja di fasilitas layanan kesehatan.
            </p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            <!-- Prodi 1 -->
            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">stethoscope</span>
                  </div>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-aktif" aria-hidden="true"></span>
                    <span data-design-text-token="label-sm">Unggul</span>
                  </span>
                </div>
                <header class="flex flex-col gap-1">
                  <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">S1 Keperawatan</h3>
                  <p class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">8 Semester · Gelar S.Kep.</p>
                </header>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                  Pembelajaran asuhan keperawatan medikal bedah, gawat darurat, dan komunitas berbasis simulasi klinik.
                </p>
              </div>
              <a href="#lahan-praktik" class="font-label text-label-lg text-light-primary hover:underline inline-flex items-center gap-1" data-design-text-token="label-lg">
                <span>Cek Wahana Praktik</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </article>

            <!-- Prodi 2 -->
            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">personal_injury</span>
                  </div>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-aktif" aria-hidden="true"></span>
                    <span data-design-text-token="label-sm">Unggul</span>
                  </span>
                </div>
                <header class="flex flex-col gap-1">
                  <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">Profesi Ners</h3>
                  <p class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">2 Semester · Gelar Ns.</p>
                </header>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                  Program pendidikan profesi penuh waktu di rumah sakit pendidikan tipe A/B dan puskesmas jejaring.
                </p>
              </div>
              <a href="#lahan-praktik" class="font-label text-label-lg text-light-primary hover:underline inline-flex items-center gap-1" data-design-text-token="label-lg">
                <span>Cek Wahana Praktik</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </article>

            <!-- Prodi 3 -->
            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">pregnant_woman</span>
                  </div>
                  <span data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">
                    <span data-design-text-token="label-sm">Baik Sekali</span>
                  </span>
                </div>
                <header class="flex flex-col gap-1">
                  <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">D3 Kebidanan</h3>
                  <p class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">6 Semester · Gelar A.Md.Keb.</p>
                </header>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                  Fokus pada asuhan kebidanan komprehensif ibu dan anak, kesehatan reproduksi, serta praktik klinik bersalin.
                </p>
              </div>
              <a href="#lahan-praktik" class="font-label text-label-lg text-light-primary hover:underline inline-flex items-center gap-1" data-design-text-token="label-lg">
                <span>Cek Wahana Praktik</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </article>

            <!-- Prodi 4 -->
            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">medication</span>
                  </div>
                  <span data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">
                    <span data-design-text-token="label-sm">Baik Sekali</span>
                  </span>
                </div>
                <header class="flex flex-col gap-1">
                  <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">S1 Farmasi</h3>
                  <p class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">8 Semester · Gelar S.Farm.</p>
                </header>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                  Penguasaan farmasi klinis, formulasi sediaan obat, serta praktik pelayanan kefarmasian di apotek dan rumah sakit.
                </p>
              </div>
              <a href="#lahan-praktik" class="font-label text-label-lg text-light-primary hover:underline inline-flex items-center gap-1" data-design-text-token="label-lg">
                <span>Cek Wahana Praktik</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </article>
          </div>
        </div>
      </section>

      <!-- 6. Modul Unggulan: Info Lahan Praktik Klinik per Prodi -->
      <section id="lahan-praktik" class="bg-light-surface-container-low border-y border-light-outline-variant py-12 md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-xl">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="max-w-2xl flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-light-primary uppercase tracking-wider" data-design-text-token="label-sm">Modul Unggulan</span>
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
                Info Lahan Praktik Klinik per Prodi
              </h2>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Cari dan saring wahana praktik klinik mitra aktif berdasarkan program studi, jenis fasilitas kesehatan, dan kota tujuan.
              </p>
            </div>
            <div class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">
              Menampilkan <span id="wahana-count">6</span> wahana aktif
            </div>
          </div>

          <!-- Filter Bar -->
          <div class="bg-light-surface rounded-xl border border-light-outline-variant p-gutter-md md:p-gutter-lg shadow-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
            <div class="md:col-span-5">
              <!-- COMPONENT: input-field-icon -->
              <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">Cari Nama Wahana atau Kota</span>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined absolute left-3 text-light-outline text-title-lg pointer-events-none" aria-hidden="true">search</span>
                  <input id="filter-search" type="search" placeholder="Contoh: RSUD, Puskesmas, Surabaya..." class="w-full rounded-md border border-light-outline-variant bg-light-surface pl-10 pr-gutter-md py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none">
                </div>
              </label>
            </div>

            <div class="md:col-span-4">
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">Program Studi</span>
                <select id="filter-prodi" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none">
                  <option value="all">Semua Program Studi</option>
                  <option value="S1 Keperawatan">S1 Keperawatan</option>
                  <option value="Profesi Ners">Profesi Ners</option>
                  <option value="D3 Kebidanan">D3 Kebidanan</option>
                  <option value="S1 Farmasi">S1 Farmasi</option>
                </select>
              </label>
            </div>

            <div class="md:col-span-3">
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">Jenis Fasilitas</span>
                <select id="filter-jenis" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none">
                  <option value="all">Semua Fasilitas</option>
                  <option value="Rumah Sakit">Rumah Sakit</option>
                  <option value="Puskesmas">Puskesmas</option>
                  <option value="Klinik">Klinik</option>
                  <option value="Apotek">Apotek</option>
                </select>
              </label>
            </div>
          </div>

          <!-- Grid Kartu Lahan Praktik -->
          <div id="wahana-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            <!-- Kartu 1 -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-prodi="Profesi Ners" data-jenis="Rumah Sakit" data-search="rsud dr. soetomo surabaya" class="wahana-card h-full bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">Profesi Ners</span>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-aktif" aria-hidden="true"></span>
                    <span data-design-text-token="label-sm">MoU Aktif</span>
                  </span>
                </div>

                <header class="flex flex-col gap-1">
                  <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">RSUD Dr. Soetomo</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant inline-flex items-center gap-1" data-design-text-token="body-md">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                    <span>Kota Surabaya · Rumah Sakit</span>
                  </p>
                </header>

                <dl class="grid grid-cols-2 gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Kuota Mahasiswa</dt>
                    <dd class="font-mono text-mono-sm text-light-on-surface tabular-nums" data-design-text-token="mono-sm">24 Mahasiswa</dd>
                  </div>
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Periode Praktik</dt>
                    <dd class="font-body text-body-md text-light-on-surface tabular-nums" data-design-text-token="body-md">Feb – Mei 2026</dd>
                  </div>
                </dl>
              </div>

              <footer class="pt-gutter-sm border-t border-light-outline-variant">
                <button type="button" onclick="openWahanaModal(&#39;RSUD Dr. Soetomo&#39;, &#39;Profesi Ners&#39;, &#39;Rumah Sakit&#39;, &#39;Kota Surabaya&#39;, &#39;24 Mahasiswa&#39;, &#39;Februari – Mei 2026&#39;, &#39;Ns. Hendra Wijaya, S.Kep., M.Kep. (0812-3450-8812)&#39;, &#39;Jl. Mayjen Prof. Dr. Moestopo No. 6-8, Surabaya&#39;)" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-95 transition-colors duration-state-change ease-state-change">
                  <span data-design-text-token="label-lg">Detail Wahana</span>
                </button>
              </footer>
            </article>

            <!-- Kartu 2 -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-prodi="S1 Keperawatan" data-jenis="Rumah Sakit" data-search="rsud dr. saiful anwar malang" class="wahana-card h-full bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">S1 Keperawatan</span>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-aktif" aria-hidden="true"></span>
                    <span data-design-text-token="label-sm">MoU Aktif</span>
                  </span>
                </div>

                <header class="flex flex-col gap-1">
                  <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">RSUD Dr. Saiful Anwar</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant inline-flex items-center gap-1" data-design-text-token="body-md">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                    <span>Kota Malang · Rumah Sakit</span>
                  </p>
                </header>

                <dl class="grid grid-cols-2 gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Kuota Mahasiswa</dt>
                    <dd class="font-mono text-mono-sm text-light-on-surface tabular-nums" data-design-text-token="mono-sm">18 Mahasiswa</dd>
                  </div>
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Periode Praktik</dt>
                    <dd class="font-body text-body-md text-light-on-surface tabular-nums" data-design-text-token="body-md">Mar – Jun 2026</dd>
                  </div>
                </dl>
              </div>

              <footer class="pt-gutter-sm border-t border-light-outline-variant">
                <button type="button" onclick="openWahanaModal(&#39;RSUD Dr. Saiful Anwar&#39;, &#39;S1 Keperawatan&#39;, &#39;Rumah Sakit&#39;, &#39;Kota Malang&#39;, &#39;18 Mahasiswa&#39;, &#39;Maret – Juni 2026&#39;, &#39;Ns. Dwi Astuti, S.Kep., M.Kes. (0813-5521-4409)&#39;, &#39;Jl. Jaksa Agung Suprapto No. 2, Malang&#39;)" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-95 transition-colors duration-state-change ease-state-change">
                  <span data-design-text-token="label-lg">Detail Wahana</span>
                </button>
              </footer>
            </article>

            <!-- Kartu 3 -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-prodi="D3 Kebidanan" data-jenis="Puskesmas" data-search="puskesmas dinoyo malang" class="wahana-card h-full bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">D3 Kebidanan</span>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-aktif" aria-hidden="true"></span>
                    <span data-design-text-token="label-sm">MoU Aktif</span>
                  </span>
                </div>

                <header class="flex flex-col gap-1">
                  <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">Puskesmas Dinoyo</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant inline-flex items-center gap-1" data-design-text-token="body-md">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                    <span>Kota Malang · Puskesmas</span>
                  </p>
                </header>

                <dl class="grid grid-cols-2 gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Kuota Mahasiswa</dt>
                    <dd class="font-mono text-mono-sm text-light-on-surface tabular-nums" data-design-text-token="mono-sm">12 Mahasiswa</dd>
                  </div>
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Periode Praktik</dt>
                    <dd class="font-body text-body-md text-light-on-surface tabular-nums" data-design-text-token="body-md">Feb – Apr 2026</dd>
                  </div>
                </dl>
              </div>

              <footer class="pt-gutter-sm border-t border-light-outline-variant">
                <button type="button" onclick="openWahanaModal(&#39;Puskesmas Dinoyo&#39;, &#39;D3 Kebidanan&#39;, &#39;Puskesmas&#39;, &#39;Kota Malang&#39;, &#39;12 Mahasiswa&#39;, &#39;Februari – April 2026&#39;, &#39;Bdn. Siti Aminah, S.Tr.Keb. (0815-7789-2104)&#39;, &#39;Jl. Keramik No. 2, Lowokwaru, Malang&#39;)" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-95 transition-colors duration-state-change ease-state-change">
                  <span data-design-text-token="label-lg">Detail Wahana</span>
                </button>
              </footer>
            </article>

            <!-- Kartu 4 -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-prodi="S1 Farmasi" data-jenis="Apotek" data-search="apotek kimia farma darmokali surabaya" class="wahana-card h-full bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">S1 Farmasi</span>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-aktif" aria-hidden="true"></span>
                    <span data-design-text-token="label-sm">MoU Aktif</span>
                  </span>
                </div>

                <header class="flex flex-col gap-1">
                  <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">Apotek Kimia Farma Darmo</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant inline-flex items-center gap-1" data-design-text-token="body-md">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                    <span>Kota Surabaya · Apotek</span>
                  </p>
                </header>

                <dl class="grid grid-cols-2 gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Kuota Mahasiswa</dt>
                    <dd class="font-mono text-mono-sm text-light-on-surface tabular-nums" data-design-text-token="mono-sm">8 Mahasiswa</dd>
                  </div>
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Periode Praktik</dt>
                    <dd class="font-body text-body-md text-light-on-surface tabular-nums" data-design-text-token="body-md">Apr – Jun 2026</dd>
                  </div>
                </dl>
              </div>

              <footer class="pt-gutter-sm border-t border-light-outline-variant">
                <button type="button" onclick="openWahanaModal(&#39;Apotek Kimia Farma Darmo&#39;, &#39;S1 Farmasi&#39;, &#39;Apotek&#39;, &#39;Kota Surabaya&#39;, &#39;8 Mahasiswa&#39;, &#39;April – Juni 2026&#39;, &#39;apt. Rina Pratiwi, S.Farm. (0812-9012-3381)&#39;, &#39;Jl. Raya Darmo No. 2-4, Surabaya&#39;)" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-95 transition-colors duration-state-change ease-state-change">
                  <span data-design-text-token="label-lg">Detail Wahana</span>
                </button>
              </footer>
            </article>

            <!-- Kartu 5 -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-prodi="D3 Kebidanan" data-jenis="Klinik" data-search="klinik pratama husada sidoarjo" class="wahana-card h-full bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">D3 Kebidanan</span>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-aktif" aria-hidden="true"></span>
                    <span data-design-text-token="label-sm">MoU Aktif</span>
                  </span>
                </div>

                <header class="flex flex-col gap-1">
                  <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">Klinik Bersalin Husada</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant inline-flex items-center gap-1" data-design-text-token="body-md">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                    <span>Kab. Sidoarjo · Klinik</span>
                  </p>
                </header>

                <dl class="grid grid-cols-2 gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Kuota Mahasiswa</dt>
                    <dd class="font-mono text-mono-sm text-light-on-surface tabular-nums" data-design-text-token="mono-sm">10 Mahasiswa</dd>
                  </div>
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Periode Praktik</dt>
                    <dd class="font-body text-body-md text-light-on-surface tabular-nums" data-design-text-token="body-md">Mar – Mei 2026</dd>
                  </div>
                </dl>
              </div>

              <footer class="pt-gutter-sm border-t border-light-outline-variant">
                <button type="button" onclick="openWahanaModal(&#39;Klinik Bersalin Husada&#39;, &#39;D3 Kebidanan&#39;, &#39;Klinik&#39;, &#39;Kab. Sidoarjo&#39;, &#39;10 Mahasiswa&#39;, &#39;Maret – Mei 2026&#39;, &#39;Bdn. Nurul Hidayah, S.Keb. (0818-4421-0092)&#39;, &#39;Jl. Ahmad Yani No. 45, Sidoarjo&#39;)" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-95 transition-colors duration-state-change ease-state-change">
                  <span data-design-text-token="label-lg">Detail Wahana</span>
                </button>
              </footer>
            </article>

            <!-- Kartu 6 -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" data-prodi="S1 Keperawatan" data-jenis="Puskesmas" data-search="puskesmas jagir surabaya" class="wahana-card h-full bg-light-surface rounded-xl border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm" data-design-text-token="label-sm">S1 Keperawatan</span>
                  <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-aktif" aria-hidden="true"></span>
                    <span data-design-text-token="label-sm">MoU Aktif</span>
                  </span>
                </div>

                <header class="flex flex-col gap-1">
                  <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">Puskesmas Jagir</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant inline-flex items-center gap-1" data-design-text-token="body-md">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                    <span>Kota Surabaya · Puskesmas</span>
                  </p>
                </header>

                <dl class="grid grid-cols-2 gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Kuota Mahasiswa</dt>
                    <dd class="font-mono text-mono-sm text-light-on-surface tabular-nums" data-design-text-token="mono-sm">16 Mahasiswa</dd>
                  </div>
                  <div class="flex flex-col">
                    <dt class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">Periode Praktik</dt>
                    <dd class="font-body text-body-md text-light-on-surface tabular-nums" data-design-text-token="body-md">Feb – Apr 2026</dd>
                  </div>
                </dl>
              </div>

              <footer class="pt-gutter-sm border-t border-light-outline-variant">
                <button type="button" onclick="openWahanaModal(&#39;Puskesmas Jagir&#39;, &#39;S1 Keperawatan&#39;, &#39;Puskesmas&#39;, &#39;Kota Surabaya&#39;, &#39;16 Mahasiswa&#39;, &#39;Februari – April 2026&#39;, &#39;Ns. Bambang Santoso, S.Kep. (0812-6670-1123)&#39;, &#39;Jl. Bendul Merisi No. 1, Wonocolo, Surabaya&#39;)" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-95 transition-colors duration-state-change ease-state-change">
                  <span data-design-text-token="label-lg">Detail Wahana</span>
                </button>
              </footer>
            </article>
          </div>

          <div id="wahana-empty" class="bg-light-surface rounded-xl border border-light-outline-variant p-gutter-xl text-center" hidden>
            <p class="font-title text-title-md text-light-on-surface mb-1" data-design-text-token="title-md">Tidak ada wahana yang sesuai</p>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Ubah kata kunci pencarian atau pilih filter program studi lainnya.</p>
          </div>
        </div>
      </section>

      <!-- 7. Fasilitas Kampus -->
      <section id="fasilitas" class="bg-light-surface py-12 md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col gap-gutter-xl">
          <div class="max-w-2xl flex flex-col gap-gutter-sm">
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">Fasilitas Kampus</h2>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
              Sarana laboratorium praktik dan simulasi klinik untuk membekali mahasiswa sebelum terjun ke wahana pelayanan kesehatan.
            </p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            <article class="h-full bg-light-surface rounded-xl border border-light-outline-variant overflow-hidden shadow-sm flex flex-col">
              <img src="{{ asset('images/content-2.jpg') }}" alt="Laboratorium Keperawatan STIKES Nusantara Medika" class="w-full h-48 object-cover" data-stitch-original-src="986ac861d6d3b592===../../images/fasilitas_lab_keperawatan.jpg">
              <div class="p-gutter-lg flex flex-col gap-1">
                <h3 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Lab Keperawatan</h3>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Simulasi asuhan keperawatan dasar, gawat darurat, dan maternitas.</p>
              </div>
            </article>

            <article class="h-full bg-light-surface rounded-xl border border-light-outline-variant overflow-hidden shadow-sm flex flex-col">
              <img src="{{ asset('images/content-3.jpg') }}" alt="Laboratorium Farmasi STIKES Nusantara Medika" class="w-full h-48 object-cover" data-stitch-original-src="3e76f769a4102f01===../../images/fasilitas_lab_farmasi.jpg">
              <div class="p-gutter-lg flex flex-col gap-1">
                <h3 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Lab Farmasi</h3>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Fasilitas peracikan sediaan steril, non-steril, dan analisis obat.</p>
              </div>
            </article>

            <article class="h-full bg-light-surface rounded-xl border border-light-outline-variant overflow-hidden shadow-sm flex flex-col">
              <img src="{{ asset('images/content-4.jpg') }}" alt="Mini Hospital STIKES Nusantara Medika" class="w-full h-48 object-cover" data-stitch-original-src="d476db5e58ff6e1a===../../images/fasilitas_mini_hospital.jpg">
              <div class="p-gutter-lg flex flex-col gap-1">
                <h3 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Mini Hospital</h3>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Bangsal simulasi terpadu lengkap dengan ruang IGD, ICU, dan bersalin.</p>
              </div>
            </article>

            <article class="h-full bg-light-surface rounded-xl border border-light-outline-variant overflow-hidden shadow-sm flex flex-col">
              <img src="{{ asset('images/content-5.jpg') }}" alt="CBT Center STIKES Nusantara Medika" class="w-full h-48 object-cover" data-stitch-original-src="afc920be8e2f485c===../../images/fasilitas_cbt_center.jpg">
              <div class="p-gutter-lg flex flex-col gap-1">
                <h3 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">CBT Center</h3>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Pusat uji kompetensi berbasis komputer berkapasitas 120 peserta.</p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- 8. Berita Terbaru & Pengumuman -->
      <section id="berita" class="bg-light-surface-container-low border-t border-light-outline-variant py-12 md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <!-- Berita Terbaru (3 Kartu) -->
          <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">Berita Terbaru</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
              <article class="h-full bg-light-surface rounded-xl border border-light-outline-variant overflow-hidden shadow-sm flex flex-col">
                <img src="{{ asset('images/content-6.jpg') }}" alt="Pelantikan dan Sumpah Profesi Ners Angkatan XIV" class="w-full h-40 object-cover" data-stitch-original-src="2964fc565e5039bb===../../images/berita_pelantikan_ners.jpg">
                <div class="p-gutter-md flex flex-col gap-gutter-sm flex-1">
                  <span class="font-mono text-mono-sm text-light-primary tabular-nums" data-design-text-token="mono-sm">22 Des 2026</span>
                  <h3 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Pelantikan Profesi Ners Angkatan XIV</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Sebanyak 118 lulusan resmi diambil sumpah profesi siap bertugas di rumah sakit.</p>
                </div>
              </article>

              <article class="h-full bg-light-surface rounded-xl border border-light-outline-variant overflow-hidden shadow-sm flex flex-col">
                <img src="{{ asset('images/content-7.jpg') }}" alt="Penandatanganan MoU Lahan Praktik Rumah Sakit Mitra" class="w-full h-40 object-cover" data-stitch-original-src="8455b788a1db1598===../../images/berita_mou_rumah_sakit.jpg">
                <div class="p-gutter-md flex flex-col gap-gutter-sm flex-1">
                  <span class="font-mono text-mono-sm text-light-primary tabular-nums" data-design-text-token="mono-sm">15 Des 2026</span>
                  <h3 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Perluasan MoU Wahana Praktik Jawa Timur</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Penambahan 6 rumah sakit dan puskesmas mitra baru untuk semester genap.</p>
                </div>
              </article>

              <article class="h-full bg-light-surface rounded-xl border border-light-outline-variant overflow-hidden shadow-sm flex flex-col">
                <img src="{{ asset('images/content-8.jpg') }}" alt="Seminar Nasional Kesehatan Masyarakat dan Keperawatan" class="w-full h-40 object-cover" data-stitch-original-src="2ed545c24a89840c===../../images/berita_seminar_kesehatan.jpg">
                <div class="p-gutter-md flex flex-col gap-gutter-sm flex-1">
                  <span class="font-mono text-mono-sm text-light-primary tabular-nums" data-design-text-token="mono-sm">08 Des 2026</span>
                  <h3 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Seminar Nasional Inovasi Pelayanan Primer</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Kolaborasi dosen dan pembimbing klinik dalam penguatan layanan puskesmas.</p>
                </div>
              </article>
            </div>
          </div>

          <!-- Pengumuman -->
          <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">Pengumuman</h2>
            <div class="bg-light-surface rounded-xl border border-light-outline-variant divide-y divide-light-outline-variant shadow-sm">
              <div class="p-gutter-md flex items-start justify-between gap-gutter-md">
                <p class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Pembekalan Praktik Klinik Semester Genap 2026</p>
                <span class="font-mono text-mono-sm text-light-primary shrink-0 tabular-nums" data-design-text-token="mono-sm">24 Des 2026</span>
              </div>
              <div class="p-gutter-md flex items-start justify-between gap-gutter-md">
                <p class="font-title text-title-md text-light-on-surface text-balance" data-design-text-token="title-md">Batas Unggah Berkas Imunisasi Mahasiswa Prodi Ners</p>
                <span class="font-mono text-mono-sm text-light-primary shrink-0 tabular-nums" data-design-text-token="mono-sm">19 Des 2026</span>
              </div>
              <div class="p-gutter-md flex items-start justify-between gap-gutter-md">
                <p class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Jadwal Try Out Uji Kompetensi CBT Nasional</p>
                <span class="font-mono text-mono-sm text-light-primary shrink-0 tabular-nums" data-design-text-token="mono-sm">12 Des 2026</span>
              </div>
              <div class="p-gutter-md flex items-start justify-between gap-gutter-md">
                <p class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Pendaftaran Beasiswa Prestasi Akademik TA 2026/2027</p>
                <span class="font-mono text-mono-sm text-light-primary shrink-0 tabular-nums" data-design-text-token="mono-sm">05 Des 2026</span>
              </div>
            </div>
          </div>
        </div>
      </section>

    </main>

  </div>

  <script>
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuToggle && mobileMenu) {
      menuToggle.addEventListener('click', () => {
        const isHidden = mobileMenu.hasAttribute('hidden');
        if (isHidden) {
          mobileMenu.removeAttribute('hidden');
          menuToggle.setAttribute('aria-expanded', 'true');
        } else {
          mobileMenu.setAttribute('hidden', '');
          menuToggle.setAttribute('aria-expanded', 'false');
        }
      });
    }

    const searchInput = document.getElementById('filter-search');
    const prodiSelect = document.getElementById('filter-prodi');
    const jenisSelect = document.getElementById('filter-jenis');
    const wahanaCards = document.querySelectorAll('.wahana-card');
    const wahanaCount = document.getElementById('wahana-count');
    const wahanaEmpty = document.getElementById('wahana-empty');

    function filterWahana() {
      const q = (searchInput.value || '').toLowerCase().trim();
      const prodi = prodiSelect.value;
      const jenis = jenisSelect.value;
      let visible = 0;

      wahanaCards.forEach((card) => {
        const matchProdi = prodi === 'all' || card.dataset.prodi === prodi;
        const matchJenis = jenis === 'all' || card.dataset.jenis === jenis;
        const matchSearch = !q || (card.dataset.search || '').includes(q);
        if (matchProdi && matchJenis && matchSearch) {
          card.removeAttribute('hidden');
          visible++;
        } else {
          card.setAttribute('hidden', '');
        }
      });

      if (wahanaCount) wahanaCount.textContent = visible;
      if (wahanaEmpty) {
        if (visible === 0) wahanaEmpty.removeAttribute('hidden');
        else wahanaEmpty.setAttribute('hidden', '');
      }
    }

    if (searchInput && prodiSelect && jenisSelect) {
      searchInput.addEventListener('input', filterWahana);
      prodiSelect.addEventListener('change', filterWahana);
      jenisSelect.addEventListener('change', filterWahana);
    }

    function openWahanaModal(nama, prodi, jenis, kota, kuota, periode, ci, alamat) {
      document.getElementById('modal-title').textContent = nama;
      document.getElementById('modal-prodi').textContent = prodi;
      document.getElementById('modal-lokasi').textContent = kota + ' · ' + jenis;
      document.getElementById('modal-kuota').textContent = kuota;
      document.getElementById('modal-periode').textContent = periode;
      document.getElementById('modal-ci').textContent = ci;
      document.getElementById('modal-alamat').textContent = alamat;
      document.getElementById('wahana-modal').removeAttribute('hidden');
    }

    function closeWahanaModal() {
      document.getElementById('wahana-modal').setAttribute('hidden', '');
    }
  </script>

@endsection
