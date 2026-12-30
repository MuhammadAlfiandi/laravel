<!-- Modal Detail Lahan Praktik -->
  <div id="wahana-modal" class="fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-light-on-surface/50" hidden role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="bg-light-surface rounded-xl border border-light-outline-variant max-w-lg w-full p-gutter-lg md:p-gutter-xl shadow-lg flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-gutter-md">
        <div>
          <span id="modal-prodi" class="inline-flex items-center px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm mb-2"></span>
          <h3 id="modal-title" class="font-headline text-headline-md text-light-on-surface"></h3>
          <p id="modal-lokasi" class="font-body text-body-md text-light-on-surface-variant"></p>
        </div>
        <button type="button" onclick="closeWahanaModal()" aria-label="Tutup detail lahan praktik" class="w-9 h-9 rounded-md border border-light-outline-variant flex items-center justify-center text-light-on-surface hover:bg-light-surface-container-low">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
        </button>
      </div>
      <dl class="grid grid-cols-1 gap-gutter-sm bg-light-surface-container-low rounded-lg p-gutter-md border border-light-outline-variant">
        <div>
          <dt class="font-label text-label-sm text-light-on-surface-variant">Alamat Lengkap</dt>
          <dd id="modal-alamat" class="font-body text-body-md text-light-on-surface"></dd>
        </div>
        <div class="grid grid-cols-2 gap-gutter-sm">
          <div>
            <dt class="font-label text-label-sm text-light-on-surface-variant">Kuota Mahasiswa</dt>
            <dd id="modal-kuota" class="font-mono text-mono-sm text-light-on-surface tabular-nums"></dd>
          </div>
          <div>
            <dt class="font-label text-label-sm text-light-on-surface-variant">Periode Praktik</dt>
            <dd id="modal-periode" class="font-body text-body-md text-light-on-surface tabular-nums"></dd>
          </div>
        </div>
        <div>
          <dt class="font-label text-label-sm text-light-on-surface-variant">Pembimbing Lapangan (CI)</dt>
          <dd id="modal-ci" class="font-body text-body-md text-light-on-surface"></dd>
        </div>
      </dl>
      <div class="flex justify-end">
        <button type="button" onclick="closeWahanaModal()" class="px-gutter-lg py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg">
          Tutup
        </button>
      </div>
    </div>
  </div>
