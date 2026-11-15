document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('modalPeminjaman');
    const modalDetail = document.getElementById('modalDetailPeminjaman');

    const btnTambah = document.getElementById('btnTambahPeminjaman');
    const btnTutupDetail = document.getElementById('btnTutupDetailPeminjaman');
    const btnTutupDetailBawah = document.getElementById('btnTutupDetailBawah');

    const searchInput = document.getElementById('searchPeminjaman');
    const filterStatus = document.getElementById('filterStatusPeminjaman');


    // =====================================
    // MODAL TAMBAH PEMINJAMAN
    // =====================================

    if (modal) {

        if (btnTambah) {
            btnTambah.addEventListener('click', function () {
                modal.classList.add('active');
            });
        }

        function tutupModal() {
            modal.classList.remove('active');
        }

        modal.querySelectorAll(
            '.btn-tutup-modal, .btn-batal'
        ).forEach(function (button) {
            button.addEventListener('click', tutupModal);
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                tutupModal();
            }
        });
    }


    // =====================================
    // MODAL DETAIL PEMINJAMAN
    // =====================================

    function tutupModalDetail() {
        if (modalDetail) {
            modalDetail.classList.remove('active');
        }
    }

    // Mengisi dan membuka detail peminjaman.
    document.querySelectorAll('.btn-detail-peminjaman').forEach(function (button) {

        button.addEventListener('click', function () {

            if (!modalDetail) return;

            const data = this.dataset;

            document.getElementById('detailIdPeminjaman').value =
                data.id || '-';

            document.getElementById('detailNamaAnggota').value =
                data.namaAnggota || '-';

            document.getElementById('detailIdAnggota').value =
                data.idAnggota || '-';

            document.getElementById('detailJudulBuku').value =
                data.judulBuku || '-';

            document.getElementById('detailIdBuku').value =
                data.idBuku || '-';

            // Tanggal sudah diformat dari Blade menjadi DD-MM-YYYY.
            document.getElementById('detailTanggalPinjam').value =
                data.tanggalPinjam || '-';

            document.getElementById('detailBatasPengembalian').value =
                data.batasPengembalian || '-';

            document.getElementById('detailStatusPeminjaman').value =
                data.status || '-';

            modalDetail.classList.add('active');
        });

    });

    if (btnTutupDetail) {
        btnTutupDetail.addEventListener('click', tutupModalDetail);
    }

    if (btnTutupDetailBawah) {
        btnTutupDetailBawah.addEventListener('click', tutupModalDetail);
    }

    if (modalDetail) {
        modalDetail.addEventListener('click', function (event) {
            if (event.target === modalDetail) {
                tutupModalDetail();
            }
        });
    }


    // =====================================
    // PENCARIAN DAN FILTER PEMINJAMAN
    // =====================================

    function filterPeminjaman() {

        const keyword = searchInput
            ? searchInput.value.toLowerCase()
            : '';

        const statusDipilih = filterStatus
            ? filterStatus.value.toLowerCase()
            : '';

        document.querySelectorAll('.baris-peminjaman').forEach(function (row) {

            const teks = row.textContent.toLowerCase();

            const status = row.querySelector('.status-peminjaman')
                ?.textContent.trim().toLowerCase() || '';

            const cocokPencarian = teks.includes(keyword);

            const cocokStatus =
                !statusDipilih || status === statusDipilih;

            row.style.display =
                cocokPencarian && cocokStatus ? '' : 'none';

        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterPeminjaman);
    }

    if (filterStatus) {
        filterStatus.addEventListener('change', filterPeminjaman);
    }

});