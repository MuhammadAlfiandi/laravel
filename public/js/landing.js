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
