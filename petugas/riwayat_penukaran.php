
<?php

$idPelanggan = (int) $_SESSION['pelanggan'];

$data = $db->sql("
    SELECT
        penukaran.*,
        petugas.user AS nama_petugas,
        hadiah.nama_hadiah
    FROM penukaran
    LEFT JOIN users AS petugas
        ON penukaran.id_petugas = petugas.id
    LEFT JOIN hadiah
        ON penukaran.id_hadiah = hadiah.id_hadiah
    WHERE penukaran.id_pelanggan = $idPelanggan
    ORDER BY penukaran.id_penukaran DESC
");

?>

<div class="container-fluid">
        <div class="row">

    <div class="col-sm-6">
        <h3 class="mb-0 mt-2">Riwayat Penukaran Hadiah</h3>
    </div>

   <div class="col-sm-6">
    <ol class="breadcrumb float-sm-end mt-2">
        <li class="breadcrumb-item">
            <a href="./?page=dashboard" class="text-decoration-none">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">
            Riwayat Penukaran Hadiah
        </li>
    </ol>
    </div>

    <div class="card">

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Penukaran</th>
                        <th>Nama Hadiah</th>
                        <th>Jumlah Stempel</th>
                        <th>Petugas</th>
                        <th>Tanggal Penukaran</th>
                        <th>Status Penukaran</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    foreach ($data as $d) {
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td><?= $d['id_penukaran']; ?></td>

                            <td>
                                <?= htmlspecialchars($d['nama_hadiah'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= $d['jumlah_stempel_digunakan']; ?> Stempel
                            </td>

                            <td>
                                <?= htmlspecialchars($d['nama_petugas'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= date('d-m-Y H:i', strtotime($d['tanggal_penukaran'])); ?>
                            </td>

                            <td>
                                <?php if ($d['status_penukaran'] == 'menunggu') { ?>

                                    <span class="badge bg-warning text-dark">
                                        Menunggu
                                    </span>

                                <?php } elseif ($d['status_penukaran'] == 'disetujui') { ?>

                                    <span class="badge bg-success">
                                        Disetujui
                                    </span>

                                <?php } elseif ($d['status_penukaran'] == 'ditolak') { ?>

                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>

                                <?php } ?>
                            </td>
                        </tr>

                    <?php } ?>

                    <?php if (empty($data)) { ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada riwayat penukaran hadiah.
                            </td>
                        </tr>
                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
