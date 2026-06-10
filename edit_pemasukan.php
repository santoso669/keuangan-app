<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM pemasukan WHERE id='$id'"
);

$data = mysqli_fetch_assoc($query);

include 'partials/header.php';
?>

<?php include 'partials/sidebar.php'; ?>

<div class="content">

    <div class="form-card">

        <h2 class="form-title">
            Edit Pemasukan
        </h2>

        <p class="form-subtitle">
            Perbarui data pemasukan yang sudah tersimpan
        </p>

        <form action="proses_edit_pemasukan.php" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?= $data['id'] ?>">

            <div class="mb-3">

                <label class="form-label">
                    Tanggal
                </label>

                <input
                    type="date"
                    name="tanggal"
                    class="form-control"
                    value="<?= $data['tanggal'] ?>"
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
                    value="<?= $data['nominal'] ?>"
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
                    value="<?= $data['keterangan'] ?>">

            </div>

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    class="btn btn-success btn-save">

                    Update Data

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