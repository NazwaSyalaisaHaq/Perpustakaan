document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // ELEMEN MODAL DAN FORM
    // =====================================

    const modal = document.getElementById('modalBuku');
    const modalDetail = document.getElementById('modalDetailBuku');

    const form = document.getElementById('formBuku');

    const btnTambah = document.getElementById('btnTambahBuku');
    const btnTutup = document.getElementById('btnTutupModal');
    const btnBatal = document.getElementById('btnBatal');
    const btnSimpan = document.getElementById('btnSimpan');

    const judulModal = document.getElementById('judulModal');
    const idBuku = document.getElementById('id_buku');

    const btnTutupDetail = document.getElementById('btnTutupDetail');

    // ELEMEN PENCARIAN DAN FILTER
    const searchBuku = document.getElementById('searchBuku');
    const filterKategori = document.getElementById('filterKategori');
    const tabelBuku = document.getElementById('tabelBuku');

    const jumlahBuku = document.querySelector('.jumlah-buku');
    const footerBuku = document.querySelector('.buku-footer span');

    // URL DARI ATRIBUT BLADE
    const storeUrl = form.dataset.storeUrl;
    const updateUrl = form.dataset.updateUrl;

    // =====================================
    // MENGATUR METHOD FORM
    // =====================================

    function aturMethodForm(method) {

        let methodInput = form.querySelector('input[name="_method"]');

        if (method === 'PUT') {

            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                form.appendChild(methodInput);
            }

            methodInput.value = 'PUT';

        } else if (methodInput) {
            methodInput.remove();
        }
    }

    // =====================================
    // MODAL TAMBAH BUKU
    // =====================================

    btnTambah.addEventListener('click', function () {

        form.reset();

        idBuku.value = '';

        form.action = storeUrl;

        aturMethodForm('POST');

        judulModal.textContent = 'Tambah Buku Baru';
        btnSimpan.textContent = 'Tambah Buku';

        modal.classList.add('active');
    });

    // =====================================
    // MODAL EDIT BUKU
    // =====================================

    document.querySelectorAll('.btn-edit').forEach(function (button) {

        button.addEventListener('click', function () {

            const id = this.dataset.id;

            form.reset();

            idBuku.value = id;

            document.getElementById('judul_buku').value = this.dataset.judul;
            document.getElementById('penulis').value = this.dataset.penulis;
            document.getElementById('kategori').value = this.dataset.kategori;
            document.getElementById('penerbit').value = this.dataset.penerbit;
            document.getElementById('tahun_terbit').value = this.dataset.tahun;
            document.getElementById('stok_tersedia').value = this.dataset.stok;

            form.action = updateUrl + '/' + encodeURIComponent(id);

            aturMethodForm('PUT');

            judulModal.textContent = 'Edit Data Buku';
            btnSimpan.textContent = 'Simpan Perubahan';

            modal.classList.add('active');
        });

    });

    // =====================================
    // MODAL DETAIL BUKU
    // =====================================

    document.querySelectorAll('.btn-detail').forEach(function (button) {

        button.addEventListener('click', function () {

            document.getElementById('detailId').textContent = this.dataset.id;
            document.getElementById('detailJudul').textContent = this.dataset.judul;
            document.getElementById('detailPenulis').textContent = this.dataset.penulis;
            document.getElementById('detailKategori').textContent = this.dataset.kategori;
            document.getElementById('detailPenerbit').textContent = this.dataset.penerbit;
            document.getElementById('detailTahun').textContent = this.dataset.tahun;
            document.getElementById('detailStok').textContent = this.dataset.stok;

            modalDetail.classList.add('active');
        });

    });

    // =====================================
    // MENUTUP MODAL TAMBAH DAN EDIT
    // =====================================

    function tutupModal() {

        modal.classList.remove('active');

        form.reset();

        idBuku.value = '';

        form.action = storeUrl;

        aturMethodForm('POST');

        judulModal.textContent = 'Tambah Buku Baru';
        btnSimpan.textContent = 'Tambah Buku';
    }

    btnTutup.addEventListener('click', tutupModal);
    btnBatal.addEventListener('click', tutupModal);

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {
            tutupModal();
        }

    });

    // =====================================
    // MENUTUP MODAL DETAIL
    // =====================================

    function tutupModalDetail() {
        modalDetail.classList.remove('active');
    }

    btnTutupDetail.addEventListener('click', tutupModalDetail);

    modalDetail.addEventListener('click', function (event) {

        if (event.target === modalDetail) {
            tutupModalDetail();
        }

    });

    // =====================================
    // PENCARIAN DAN FILTER KATEGORI BUKU
    // =====================================

    if (searchBuku && filterKategori && tabelBuku) {

        const tbody = tabelBuku.querySelector('tbody');

        const barisBuku = Array.from(
            tbody.querySelectorAll('tr.baris-buku')
        );

        // BARIS JIKA HASIL TIDAK DITEMUKAN
        const barisTidakDitemukan = document.createElement('tr');

        barisTidakDitemukan.innerHTML = `
            <td colspan="9" class="data-kosong">
                <div>
                    <span>▤</span>
                    <p>Buku tidak ditemukan.</p>
                    <small>Coba gunakan kata kunci atau kategori lain.</small>
                </div>
            </td>
        `;

        barisTidakDitemukan.style.display = 'none';

        tbody.appendChild(barisTidakDitemukan);

        function filterBuku() {

            const kataKunci = searchBuku.value.trim().toLowerCase();
            const kategoriDipilih = filterKategori.value.trim().toLowerCase();

            let jumlahTampil = 0;

            barisBuku.forEach(function (baris) {

                const informasiBuku = baris.cells[1]?.textContent.toLowerCase() || '';
                const kategoriBuku = baris.cells[2]?.textContent.trim().toLowerCase() || '';
                const penulisBuku = baris.cells[3]?.textContent.toLowerCase() || '';

                const cocokPencarian =
                    informasiBuku.includes(kataKunci) ||
                    penulisBuku.includes(kataKunci);

                const cocokKategori =
                    kategoriDipilih === '' ||
                    kategoriBuku === kategoriDipilih;

                const tampilkan = cocokPencarian && cocokKategori;

                baris.style.display = tampilkan ? '' : 'none';

                if (tampilkan) {

                    jumlahTampil++;

                    // MENYESUAIKAN NOMOR URUT
                    baris.cells[0].textContent = jumlahTampil;
                }

            });

            // MENAMPILKAN PESAN JIKA TIDAK ADA HASIL
            barisTidakDitemukan.style.display =
                jumlahTampil === 0 ? '' : 'none';

            // MEMPERBARUI JUMLAH BUKU
            if (jumlahBuku) {
                jumlahBuku.textContent = jumlahTampil + ' judul ditampilkan';
            }

            if (footerBuku) {
                footerBuku.textContent = 'Menampilkan ' + jumlahTampil + ' data buku';
            }
        }

        // PENCARIAN SAAT MENGETIK
searchBuku.addEventListener('input', filterBuku);

// PENCARIAN SAAT MENEKAN ENTER
searchBuku.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        filterBuku();
    }
});
        // FILTER SAAT KATEGORI DIPILIH
        filterKategori.addEventListener('change', filterBuku);

        // JALANKAN FILTER SAAT HALAMAN DIBUKA
        filterBuku();
    }

});