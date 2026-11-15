document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // MODAL PENGEMBALIAN
    // =====================================

    const modal = document.getElementById('modalPengembalian');
    const btnTambah = document.getElementById('btnTambahPengembalian');
    const btnTutup = document.getElementById('btnTutupPengembalian');
    const btnBatal = document.getElementById('btnBatalPengembalian');

    function bukaModal() {
        if (modal) {
            modal.classList.add('active');
        }
    }

    function tutupModal() {
        if (modal) {
            modal.classList.remove('active');
        }
    }

    if (btnTambah) {
        btnTambah.addEventListener('click', bukaModal);
    }

    if (btnTutup) {
        btnTutup.addEventListener('click', tutupModal);
    }

    if (btnBatal) {
        btnBatal.addEventListener('click', tutupModal);
    }

    // Menutup modal ketika area luar diklik.
    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                tutupModal();
            }
        });
    }

    // =====================================
    // PENCARIAN RIWAYAT PENGEMBALIAN
    // =====================================

    const searchInput = document.getElementById('searchPengembalian');
    const tabel = document.getElementById('tabelPengembalian');

    if (searchInput && tabel) {
        searchInput.addEventListener('input', function () {

            const keyword = this.value.toLowerCase();
            const rows = tabel.querySelectorAll('.baris-pengembalian');

            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });

        });
    }

    // =====================================
// MEMBUKA KEMBALI MODAL JIKA VALIDASI GAGAL
// =====================================

const selectedLoan = document.querySelector(
    '#id_peminjaman option:checked'
);

const validationError = document.querySelector(
    '.alert-error'
);

const laravelValidationError = document.querySelector(
    '.alert-danger'
);

if (
    modal &&
    (
        (selectedLoan && selectedLoan.value && validationError) ||
        laravelValidationError
    )
) {
    bukaModal();
}
});