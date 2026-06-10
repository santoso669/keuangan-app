<?php
include 'koneksi.php';
include 'partials/header.php';

$total = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT SUM(nominal) as total FROM pemasukan"
    )
);

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM pemasukan ORDER BY id DESC"
);
?>

<?php include 'partials/sidebar.php'; ?>

<div class="content">

    <div class="page-header">

        <div>
            <h2 class="fw-bold mb-1">
                Data Pemasukan
            </h2>

            <p class="text-muted">
                Kelola seluruh pemasukan keuangan
            </p>
        </div>

        <a href="tambah_pemasukan.php"
           class="btn btn-success btn-custom">

            + Tambah Pemasukan

        </a>

    </div>

    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card summary-card">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Pemasukan
                    </h6>

                    <h3 class="fw-bold text-success">
                        Rp <?= number_format($total['total'] ?? 0,0,',','.') ?>
                    </h3>

                </div>

            </div>

        </div>

    </div>

    <div class="table-modern">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Nominal</th>
                    <th>Keterangan</th>
                    <th width="180">Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;
            while($row = mysqli_fetch_assoc($data)){
            ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $row['tanggal'] ?></td>

                    <td>

                        <span class="badge-rp">

                            Rp <?= number_format($row['nominal'],0,',','.') ?>

                        </span>

                    </td>

                    <td><?= $row['keterangan'] ?></td>

                    <td>

                        <a href="edit_pemasukan.php?id=<?= $row['id'] ?>"
                           class="btn btn-warning btn-sm action-btn">

                            Edit

                        </a>

                        <a href="hapus_pemasukan.php?id=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm action-btn"
                           onclick="return confirm('Yakin hapus data?')">

                            Hapus

                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include 'partials/footer.php'; ?>