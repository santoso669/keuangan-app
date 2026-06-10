<?php
include 'partials/header.php';
?>

<?php include 'partials/sidebar.php'; ?>

<div class="content">

    <div class="form-card">

        <h2 class="form-title">
            Tambah Pemasukan
        </h2>

        <p class="form-subtitle">
            Tambahkan data pemasukan baru ke sistem
        </p>

        <form action="proses_tambah_pemasukan.php" method="POST">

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
                    placeholder="Masukkan nominal pemasukan"
                    required>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Keterangan
                </label>

                <input
                    type="text"
                    name="keterangan"
                    class="form-control"
                    placeholder="Contoh: Penjualan Produk">

            </div>

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    class="btn btn-success btn-save">

                    Simpan Data

                </button>

                <a
                    href="pemasukan.php"
                    class="btn btn-secondary btn-back">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

<?php include 'partials/footer.php'; ?>