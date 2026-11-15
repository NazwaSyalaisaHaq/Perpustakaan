document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // MENGAMBIL ELEMEN
    // =====================================

    const modal = document.getElementById('modalAnggota');
    const modalDetail = document.getElementById('modalDetailAnggota');
    const form = document.getElementById('formAnggota');

    const btnTambah = document.getElementById('btnTambahAnggota');
    const searchInput = document.getElementById('searchAnggota');
    const filterStatus = document.getElementById('filterStatus');

    if (!modal || !form) return;

    const inputId = document.getElementById('id_anggota');
    const judulModal = document.getElementById('judulModalAnggota');
    const btnSimpan = document.getElementById('btnSimpanAnggota');

    const storeUrl = form.dataset.storeUrl;
    const updateUrl = form.dataset.updateUrl;


    // =====================================
    // FORMAT TANGGAL DETAIL
    // =====================================

    function formatTanggalDetail(tanggal) {

    if (!tanggal || tanggal === '-') {
        return '-';
    }

    // Mengambil bagian tanggal dari format ISO
    const match = String(tanggal).match(/^(\d{4})-(\d{2})-(\d{2})/);

    if (match) {
        const tahun = match[1];
        const bulan = match[2];
        const hari = match[3];

        return `${hari}-${bulan}-${tahun}`;
    }

    return tanggal;
}

    // =====================================
    // MODAL TAMBAH ANGGOTA
    // =====================================

    if (btnTambah) {

        btnTambah.addEventListener('click', function () {

            form.reset();

            inputId.value = '';
            form.action = storeUrl;

            form.querySelector('input[name="_method"]')?.remove();

            judulModal.textContent = 'Tambah Anggota Baru';
            btnSimpan.textContent = 'Simpan';

            modal.classList.add('active');

        });

    }


    // =====================================
    // MENUTUP MODAL
    // =====================================

    function tutupModalTambah() {
        modal.classList.remove('active');
    }

    function tutupModalDetail() {

        if (modalDetail) {
            modalDetail.classList.remove('active');
        }

    }

    document.querySelectorAll('.btn-tutup-modal, .btn-batal')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                tutupModalTambah();
                tutupModalDetail();

            });

        });

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {
            tutupModalTambah();
        }

    });

    if (modalDetail) {

        modalDetail.addEventListener('click', function (event) {

            if (event.target === modalDetail) {
                tutupModalDetail();
            }

        });

    }


    // =====================================
    // MODAL EDIT ANGGOTA
    // =====================================

    document.querySelectorAll('.btn-edit-anggota')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const data = this.dataset;

                form.reset();

                inputId.value = data.id;
                form.action = updateUrl + '/' + encodeURIComponent(data.id);

                let methodInput = form.querySelector('input[name="_method"]');

                if (!methodInput) {

                    methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';

                    form.appendChild(methodInput);

                }

                methodInput.value = 'PUT';

                form.querySelector('[name="nama_anggota"]').value = data.nama || '';
                form.querySelector('[name="email"]').value = data.email || '';
                form.querySelector('[name="no_hp"]').value = data.hp || '';
                form.querySelector('[name="alamat"]').value = data.alamat || '';

                // Tanggal edit tetap menggunakan format asli YYYY-MM-DD
                form.querySelector('[name="tanggal_daftar"]').value = data.tanggal || '';

                form.querySelector('[name="status"]').value = data.status || 'Aktif';

                judulModal.textContent = 'Edit Anggota';
                btnSimpan.textContent = 'Simpan Perubahan';

                modal.classList.add('active');

            });

        });


    // =====================================
    // MODAL DETAIL ANGGOTA
    // =====================================

    document.querySelectorAll('.btn-detail-anggota')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const data = this.dataset;

                document.getElementById('detailNamaAnggota').textContent =
                    data.nama || '-';

                document.getElementById('detailEmailAnggota').textContent =
                    data.email || '-';

                document.getElementById('detailHpAnggota').textContent =
                    data.hp || '-';

                document.getElementById('detailAlamatAnggota').textContent =
                    data.alamat || '-';

                // Mengubah tanggal menjadi DD-MM-YYYY
                document.getElementById('detailTanggalAnggota').textContent =
                    formatTanggalDetail(data.tanggal);

                document.getElementById('detailStatusAnggota').textContent =
                    data.status || '-';

                if (modalDetail) {
                    modalDetail.classList.add('active');
                }

            });

        });


    // =====================================
    // PENCARIAN DAN FILTER ANGGOTA
    // =====================================

    function filterAnggota() {

        const keyword = searchInput
            ? searchInput.value.toLowerCase().trim()
            : '';

        const statusDipilih = filterStatus
            ? filterStatus.value.toLowerCase()
            : '';

        const rows = document.querySelectorAll('.baris-anggota');

        let nomor = 1;
        let jumlahTampil = 0;

        rows.forEach(function (row) {

            const teks = row.textContent.toLowerCase();

            const status = row.querySelector('.status-anggota')
                ?.textContent.toLowerCase().trim() || '';

            const cocokPencarian = teks.includes(keyword);
            const cocokStatus = !statusDipilih || status === statusDipilih;

            if (cocokPencarian && cocokStatus) {

                row.style.display = '';

                // Memperbarui nomor urut
                row.cells[0].textContent = nomor++;

                jumlahTampil++;

            } else {

                row.style.display = 'none';

            }

        });


        // Memperbarui jumlah anggota yang ditampilkan
        const jumlahElement = document.querySelector('.jumlah-anggota');

        if (jumlahElement) {
            jumlahElement.textContent = jumlahTampil + ' anggota ditampilkan';
        }


        // Memperbarui footer
        const footer = document.querySelector('.anggota-footer span');

        if (footer) {
            footer.textContent = 'Menampilkan ' + jumlahTampil + ' data anggota';
        }

    }


    if (searchInput) {
        searchInput.addEventListener('input', filterAnggota);
    }

    if (filterStatus) {
        filterStatus.addEventListener('change', filterAnggota);
    }

});