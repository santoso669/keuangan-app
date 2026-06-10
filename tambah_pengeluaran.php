<?php
include 'partials/header.php';
?>

<?php include 'partials/sidebar.php'; ?>

<div class="content">

    <div class="form-card">

        <h2 class="form-title">
            Tambah Pengeluaran
        </h2>

        <p class="form-subtitle">
            Tambahkan data pengeluaran baru ke sistem
        </p>

        <form action="proses_tambah_pengeluaran.php" method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Tanggal
                </label>

                <input
                    type="date"
                    name="tanggal"
                    class="form-control"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Nominal
                </label>

                <input
                    type="number"
                    name="nominal"
                    class="form-control"
                    placeholder="Masukkan nominal pengeluaran"
                    required>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Detail Pengeluaran
                </label>

                <textarea
                    name="detail"
                    rows="4"
                    class="form-control"
                    placeholder="Contoh: Pembelian bahan baku"
                    required></textarea>

            </div>

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    class="btn btn-danger btn-save">

                    Simpan Data

                </button>

                <a
                    href="pengeluaran.php"
                    class="btn btn-secondary btn-back">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

<?php include 'partials/footer.php'; ?>