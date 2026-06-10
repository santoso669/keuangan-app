<?php
include 'koneksi.php';

$pemasukan = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT SUM(nominal) as total FROM pemasukan"
    )
);

$pengeluaran = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT SUM(nominal) as total FROM pengeluaran"
    )
);

$total_pemasukan = $pemasukan['total'] ?? 0;
$total_pengeluaran = $pengeluaran['total'] ?? 0;
$saldo = $total_pemasukan - $total_pengeluaran;

include 'partials/header.php';
?>

<?php include 'partials/sidebar.php'; ?>

<div class="content">

    <div class="mb-4">
        <h2 class="fw-bold">Dashboard</h2>
        <p class="text-muted">
            Ringkasan keuangan Anda
        </p>
    </div>

    <div class="row">

        <!-- Pemasukan -->
        <div class="col-md-4 mb-4">
            <div class="card card-custom">
                <div class="card-body">

                    <h6 class="text-success">
                        Total Pemasukan
                    </h6>

                    <h3 class="fw-bold">
                        Rp <?= number_format($total_pemasukan,0,',','.') ?>
                    </h3>

                </div>
            </div>
        </div>

        <!-- Pengeluaran -->
        <div class="col-md-4 mb-4">
            <div class="card card-custom">
                <div class="card-body">

                    <h6 class="text-danger">
                        Total Pengeluaran
                    </h6>

                    <h3 class="fw-bold">
                        Rp <?= number_format($total_pengeluaran,0,',','.') ?>
                    </h3>

                </div>
            </div>
        </div>

        <!-- Saldo -->
        <div class="col-md-4 mb-4">
            <div class="card card-custom">
                <div class="card-body">

                    <h6 class="text-primary">
                        Saldo Saat Ini
                    </h6>

                    <h3 class="fw-bold">
                        Rp <?= number_format($saldo,0,',','.') ?>
                    </h3>

                </div>
            </div>
        </div>

    </div>

    <!-- Riwayat Terbaru -->
    <div class="card card-custom mt-3">

        <div class="card-header bg-white border-0">
            <h5 class="mb-0">
                Riwayat Pemasukan Terbaru
            </h5>
        </div>

        <div class="card-body">

            <table class="table">

                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>

                <?php

                $data = mysqli_query(
                    $koneksi,
                    "SELECT * FROM pemasukan
                     ORDER BY id DESC
                     LIMIT 5"
                );

                while($row = mysqli_fetch_assoc($data)){

                ?>

                    <tr>
                        <td><?= $row['tanggal'] ?></td>
                        <td>
                            Rp <?= number_format($row['nominal'],0,',','.') ?>
                        </td>
                        <td><?= $row['keterangan'] ?></td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include 'partials/footer.php'; ?>