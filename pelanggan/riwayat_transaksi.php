
<?php

$idPelanggan = (int) $_SESSION['pelanggan'];

$data = $db->sql("
    SELECT
        transaksi.*,
        petugas.user AS nama_petugas,
        (
            SELECT COUNT(*)
            FROM detail_transaksi
            WHERE detail_transaksi.id_transaksi = transaksi.id_transaksi
        ) AS jumlah_produk
    FROM transaksi
    LEFT JOIN users AS petugas
        ON transaksi.id_petugas = petugas.id
    WHERE transaksi.id_pelanggan = $idPelanggan
    ORDER BY transaksi.id_transaksi DESC
");

?>

<div class="container-fluid">

        <div class="row">

    <div class="col-sm-6">
        <h3 class="mb-0 mt-2">Riwayat Transaksi</h3>
    </div>

   <div class="col-sm-6">
    <ol class="breadcrumb float-sm-end mt-2">
        <li class="breadcrumb-item">
            <a href="./?page=dashboard" class="text-decoration-none">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">
            Transaksi Saya
        </li>
    </ol>
    </div>

    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Tanggal Transaksi</th>
                        <th>Petugas</th>
                        <th>Jumlah Produk</th>
                        <th>Total Harga</th>
                        <th>Metode Pembayaran</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    foreach ($data as $d) {
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td>
                                <?= $d['id_transaksi']; ?>
                            </td>

                            <td>
                                <?= date(
                                    'd-m-Y H:i',
                                    strtotime($d['tanggal_transaksi'])
                                ); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($d['nama_petugas'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= (int) $d['jumlah_produk']; ?> Produk
                            </td>

                            <td>
                                Rp <?= number_format(
                                    $d['total_harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </td>

                            <td>
                                <?php if ($d['metode_pembayaran'] == 'QRIS') { ?>

                                    <span class="badge bg-primary">
                                        QRIS
                                    </span>

                                <?php } else { ?>

                                    <span class="badge bg-success">
                                        Tunai
                                    </span>

                                <?php } ?>
                            </td>
                        </tr>

                    <?php } ?>

                    <?php if (empty($data)) { ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>
    </div>

</div>
