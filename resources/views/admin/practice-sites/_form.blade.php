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

@php
  $inputClass = 'w-full h-12 px-4 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary transition-colors duration-state-change ease-state-change';
  $labelClass = 'block font-label text-label-lg text-light-on-surface mb-2';
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
  <div class="md:col-span-2">
    <label for="name" class="{{ $labelClass }}" data-design-text-token="label-lg">Nama Lahan Praktik</label>
    <input id="name" name="name" type="text" value="{{ old('name', $practiceSite->name) }}" required placeholder="Contoh: RSUD Dr. Soetomo" class="{{ $inputClass }}" data-design-text-token="body-md">
  </div>

  <div>
    <label for="study_program" class="{{ $labelClass }}" data-design-text-token="label-lg">Program Studi</label>
    <input id="study_program" name="study_program" type="text" value="{{ old('study_program', $practiceSite->study_program) }}" required placeholder="Contoh: Profesi Ners" class="{{ $inputClass }}" data-design-text-token="body-md">
  </div>

  <div>
    <label for="facility_type" class="{{ $labelClass }}" data-design-text-token="label-lg">Jenis Fasilitas</label>
    <input id="facility_type" name="facility_type" type="text" value="{{ old('facility_type', $practiceSite->facility_type) }}" required placeholder="Contoh: Rumah Sakit" class="{{ $inputClass }}" data-design-text-token="body-md">
  </div>

  <div>
    <label for="city" class="{{ $labelClass }}" data-design-text-token="label-lg">Kota/Kabupaten</label>
    <input id="city" name="city" type="text" value="{{ old('city', $practiceSite->city) }}" required placeholder="Contoh: Kota Surabaya" class="{{ $inputClass }}" data-design-text-token="body-md">
  </div>

  <div>
    <label for="quota" class="{{ $labelClass }}" data-design-text-token="label-lg">Kuota Mahasiswa</label>
    <input id="quota" name="quota" type="number" min="0" value="{{ old('quota', $practiceSite->quota ?? 0) }}" required class="{{ $inputClass }}" data-design-text-token="body-md">
  </div>

  <div>
    <label for="period_short" class="{{ $labelClass }}" data-design-text-token="label-lg">Periode Singkat</label>
    <input id="period_short" name="period_short" type="text" value="{{ old('period_short', $practiceSite->period_short) }}" required placeholder="Contoh: Feb - Mei 2026" class="{{ $inputClass }}" data-design-text-token="body-md">
  </div>

  <div>
    <label for="period_full" class="{{ $labelClass }}" data-design-text-token="label-lg">Periode Lengkap</label>
    <input id="period_full" name="period_full" type="text" value="{{ old('period_full', $practiceSite->period_full) }}" required placeholder="Contoh: Februari - Mei 2026" class="{{ $inputClass }}" data-design-text-token="body-md">
  </div>

  <div>
    <label for="mou_status" class="{{ $labelClass }}" data-design-text-token="label-lg">Status MoU</label>
    <input id="mou_status" name="mou_status" type="text" value="{{ old('mou_status', $practiceSite->mou_status ?? 'MoU Aktif') }}" required placeholder="Contoh: MoU Aktif" class="{{ $inputClass }}" data-design-text-token="body-md">
  </div>

  <div>
    <label for="ci_contact" class="{{ $labelClass }}" data-design-text-token="label-lg">Kontak Pembimbing Lapangan (CI)</label>
    <input id="ci_contact" name="ci_contact" type="text" value="{{ old('ci_contact', $practiceSite->ci_contact) }}" required placeholder="Nama & nomor telepon" class="{{ $inputClass }}" data-design-text-token="body-md">
  </div>

  <div class="md:col-span-2">
    <label for="address" class="{{ $labelClass }}" data-design-text-token="label-lg">Alamat Lengkap</label>
    <textarea id="address" name="address" rows="3" required placeholder="Alamat lengkap lahan praktik" class="w-full px-4 py-3 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary transition-colors duration-state-change ease-state-change" data-design-text-token="body-md">{{ old('address', $practiceSite->address) }}</textarea>
  </div>

  <div class="md:col-span-2">
    <label for="search_keywords" class="{{ $labelClass }}" data-design-text-token="label-lg">Kata Kunci Pencarian <span class="font-normal text-light-on-surface-variant">(opsional)</span></label>
    <input id="search_keywords" name="search_keywords" type="text" value="{{ old('search_keywords', $practiceSite->search_keywords) }}" placeholder="Contoh: rsud dr. soetomo surabaya" class="{{ $inputClass }}" data-design-text-token="body-md">
  </div>
</div>

<div class="mt-8 flex flex-wrap items-center justify-end gap-gutter-sm">
  <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center gap-1.5 px-gutter-lg py-2.5 rounded-md bg-light-surface text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
    <span data-design-text-token="label-lg">Batal</span>
  </a>
  <button type="submit" class="inline-flex items-center justify-center gap-1.5 px-gutter-lg py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span>
    <span data-design-text-token="label-lg">{{ $submitLabel ?? 'Simpan' }}</span>
  </button>
</div>
