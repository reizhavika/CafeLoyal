
<?php

// ID pelanggan yang sedang login
$idPelanggan = (int) $_SESSION['pelanggan'];

// Ambil nama pelanggan
$dataPelanggan = $db->get("users", [
    'id' => $idPelanggan
]);

$namaPelanggan = $dataPelanggan['user'] ?? 'Pelanggan';


// Ambil ringkasan stempel
$dataRingkasan = $db->sql("
    SELECT
        COALESCE((
            SELECT SUM(jumlah_stempel)
            FROM stempel
            WHERE id_pelanggan = $idPelanggan
        ), 0) AS total_stempel,

        COALESCE((
            SELECT SUM(jumlah_stempel_digunakan)
            FROM penukaran
            WHERE id_pelanggan = $idPelanggan
              AND status_penukaran = 'disetujui'
        ), 0) AS total_digunakan,

        (
            SELECT COUNT(*)
            FROM penukaran
            WHERE id_pelanggan = $idPelanggan
              AND status_penukaran = 'disetujui'
        ) AS total_hadiah
");

$totalStempel = (int) ($dataRingkasan[0]['total_stempel'] ?? 0);
$totalDigunakan = (int) ($dataRingkasan[0]['total_digunakan'] ?? 0);
$totalHadiah = (int) ($dataRingkasan[0]['total_hadiah'] ?? 0);

// Hitung stempel yang masih tersedia
$stempelTersedia = max(0, $totalStempel - $totalDigunakan);

// Target penukaran
$targetStempel = 5;

// Batasi tampilan kartu stempel maksimal 5
$stempelTampil = min($targetStempel, $stempelTersedia);

// Hitung persentase progress
$persentase = min(100, ($stempelTampil / $targetStempel) * 100);

// Hitung kekurangan stempel
$sisaStempel = max(0, $targetStempel - $stempelTersedia);


// Ambil riwayat stempel masuk dan keluar
$riwayat = $db->sql("
    SELECT *
    FROM (
        SELECT
            stempel.tanggal_stempel AS tanggal,
            'masuk' AS jenis,
            stempel.jumlah_stempel AS jumlah,
            CONCAT(
                'Stempel dari transaksi ',
                transaksi.id_transaksi
            ) AS keterangan
        FROM stempel
        LEFT JOIN transaksi
            ON stempel.id_transaksi = transaksi.id_transaksi
        WHERE stempel.id_pelanggan = $idPelanggan

        UNION ALL

        SELECT
            penukaran.tanggal_penukaran AS tanggal,
            'keluar' AS jenis,
            penukaran.jumlah_stempel_digunakan AS jumlah,
            CONCAT(
                'Penukaran hadiah: ',
                hadiah.nama_hadiah
            ) AS keterangan
        FROM penukaran
        LEFT JOIN hadiah
            ON penukaran.id_hadiah = hadiah.id_hadiah
        WHERE penukaran.id_pelanggan = $idPelanggan
          AND penukaran.status_penukaran = 'disetujui'
    ) AS riwayat_stempel
    ORDER BY tanggal DESC
");

?>

<!--begin::App Content Header-->
<div class="app-content-header">

    <div class="container-fluid">

        <div class="row">

            <div class="col-sm-6">
                <h3 class="mb-0 mt-2">Stempel Saya</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="./?page=dashboard">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Stempel Saya
                    </li>
                </ol>
            </div>

        </div>

        <p class="text-secondary mb-0">
            Selamat datang, <?= htmlspecialchars($namaPelanggan); ?>!
            Berikut adalah informasi stempel loyalitas kamu.
        </p>

    </div>

</div>
<!--end::App Content Header-->


<!--begin::App Content-->
<div class="app-content">

    <div class="container-fluid">

        <!-- RINGKASAN STAMPEL -->
        <div class="row">

            <!-- Stempel Saat Ini -->
            <div class="col-lg-4 col-md-6 col-12">

                <div class="card text-bg-primary">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>
                                <h5>Stempel Saat Ini</h5>
                                <h2 class="fw-bold">
                                    <?= $stempelTersedia; ?>
                                </h2>
                                <p class="mb-0">
                                    Jumlah stempel yang tersedia.
                                </p>
                            </div>

                            <div>
                                <i class="bi bi-award" style="font-size: 45px;"></i>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Total Stempel Diperoleh -->
            <div class="col-lg-4 col-md-6 col-12">

                <div class="card text-bg-success">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>
                                <h5>Total Stempel Diperoleh</h5>
                                <h2 class="fw-bold">
                                    <?= $totalStempel; ?>
                                </h2>
                                <p class="mb-0">
                                    Stempel yang pernah diperoleh.
                                </p>
                            </div>

                            <div>
                                <i class="bi bi-patch-check" style="font-size: 45px;"></i>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Total Hadiah -->
            <div class="col-lg-4 col-md-6 col-12">

                <div class="card text-bg-warning">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>
                                <h5>Hadiah Diperoleh</h5>
                                <h2 class="fw-bold">
                                    <?= $totalHadiah; ?>
                                </h2>
                                <p class="mb-0">
                                    Hadiah yang berhasil ditukarkan.
                                </p>
                            </div>

                            <div>
                                <i class="bi bi-gift" style="font-size: 45px;"></i>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
        <!--end::Ringkasan Stempel-->


        <!-- KARTU STAMPEL -->
        <div class="card mt-3">

            <div class="card-header">

                <h5 class="card-title mb-0">
                    <i class="bi bi-award me-2"></i>
                    Kartu Stempel CafeLoyal
                </h5>

            </div>

            <div class="card-body">

                <p class="text-secondary">
                    Kumpulkan 5 stempel untuk memenuhi syarat penukaran
                    hadiah. Setiap hadiah dapat memiliki kebutuhan stempel
                    yang berbeda.
                </p>

                <style>
                    .stampel-circle {
                        width: 70px;
                        height: 70px;
                        border-radius: 50%;
                        border: 3px dashed #adb5bd;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 27px;
                        color: #adb5bd;
                        margin: auto;
                        transition: 0.2s;
                    }

                    .stampel-circle.terisi {
                        background: #198754;
                        border: 3px solid #198754;
                        color: white;
                    }

                    .stampel-item {
                        text-align: center;
                        margin-bottom: 20px;
                    }

                    .stampel-item small {
                        display: block;
                        margin-top: 8px;
                    }
                </style>


                <!-- Lingkaran Stempel -->
                <div class="row justify-content-center mt-4">

                    <?php for ($i = 1; $i <= $targetStempel; $i++): ?>

                        <div class="col-4 col-md-2 stampel-item">

                            <div class="stampel-circle
                                <?= ($i <= $stempelTampil) ? 'terisi' : ''; ?>">

                                <?php if ($i <= $stempelTampil): ?>

                                    <i class="bi bi-check-lg"></i>

                                <?php else: ?>

                                    <i class="bi bi-cup-hot"></i>

                                <?php endif; ?>

                            </div>

                            <small>Stempel <?= $i; ?></small>

                        </div>

                    <?php endfor; ?>

                </div>


                <!-- Progress Bar -->
                <div class="progress mt-3" style="height: 20px;">

                    <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        style="width: <?= $persentase; ?>%;"
                        aria-valuenow="<?= $persentase; ?>"
                        aria-valuemin="0"
                        aria-valuemax="100"
                    >
                        <?= round($persentase); ?>%
                    </div>

                </div>


                <!-- Informasi Stempel -->
                <div class="text-center mt-3">

                    <?php if ($stempelTersedia >= $targetStempel): ?>

                        <div class="alert alert-success">

                            <i class="bi bi-check-circle-fill me-1"></i>

                            <strong>Selamat!</strong>
                            Kamu sudah memiliki <?= $stempelTersedia; ?>
                            stempel.

                            <br>

                            Silakan lihat daftar hadiah untuk mengetahui
                            hadiah yang dapat ditukarkan.

                        </div>

                    <?php else: ?>

                        <p class="mb-0">
                            Kamu membutuhkan
                            <strong><?= $sisaStempel; ?> stempel lagi</strong>
                            untuk mencapai 5 stempel.
                        </p>

                    <?php endif; ?>

                </div>

            </div>

        </div>
        <!--end::Kartu Stempel-->


        <!-- RIWAYAT STAMPEL -->
        <div class="card mt-3">

            <div class="card-header">

                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Riwayat Stempel
                </h5>

            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped table-hover">

                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($riwayat)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($riwayat as $row): ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($row['tanggal']); ?>
                                    </td>

                                    <td>

                                        <?php if ($row['jenis'] == 'masuk'): ?>

                                            <span class="badge text-bg-success">
                                                Stempel Masuk
                                            </span>

                                        <?php else: ?>

                                            <span class="badge text-bg-danger">
                                                Stempel Keluar
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>
                                        <?= ($row['jenis'] == 'masuk') ? '+' : '-'; ?>
                                        <?= (int) $row['jumlah']; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['keterangan'] ?? '-'); ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada riwayat stempel.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
        <!--end::Riwayat Stempel-->

    </div>

</div>
<!--end::App Content-->
