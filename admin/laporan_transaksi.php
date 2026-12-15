
<?php

$tanggalMulai = $_POST['tanggal_mulai'] ?? '';
$tanggalAkhir = $_POST['tanggal_akhir'] ?? '';

$where = "";

if (!empty($tanggalMulai) && !empty($tanggalAkhir)) {
    $mulai = addslashes($tanggalMulai);
    $akhir = addslashes($tanggalAkhir);

    $where = "WHERE DATE(transaksi.tanggal_transaksi)
              BETWEEN '$mulai' AND '$akhir'";
} elseif (!empty($tanggalMulai)) {
    $mulai = addslashes($tanggalMulai);
    $where = "WHERE DATE(transaksi.tanggal_transaksi) >= '$mulai'";
} elseif (!empty($tanggalAkhir)) {
    $akhir = addslashes($tanggalAkhir);
    $where = "WHERE DATE(transaksi.tanggal_transaksi) <= '$akhir'";
}

$data = $db->sql("
    SELECT
        transaksi.*,
        pelanggan.user AS nama_pelanggan,
        petugas.user AS nama_petugas,
        (
            SELECT COUNT(*)
            FROM detail_transaksi
            WHERE detail_transaksi.id_transaksi = transaksi.id_transaksi
        ) AS jumlah_produk
    FROM transaksi
    LEFT JOIN users AS pelanggan
        ON transaksi.id_pelanggan = pelanggan.id
    LEFT JOIN users AS petugas
        ON transaksi.id_petugas = petugas.id
    $where
    ORDER BY transaksi.id_transaksi DESC
");

$totalTransaksi = count($data);
$totalPemasukan = 0;

foreach ($data as $d) {
    $totalPemasukan += $d['total_harga'];
}

?>

<script>
function cetakLaporan() {
    window.print();
}
</script>

<main class="app-main">

    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Laporan Transaksi</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="./">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Laporan Transaksi
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">

                    <!--begin::Card-->
                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">Laporan Transaksi</h3>

                            <div class="card-tools">
                                <button
                                    type="button"
                                    class="btn btn-tool"
                                    data-lte-toggle="card-collapse"
                                    aria-label="Collapse card"
                                >
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                </button>
                            </div>
                        </div>

                        <!-- /.card-header -->

                        <div class="card-body">

                            <!-- Filter Tanggal -->
                            <form method="post" action="./?page=laporan_transaksi">
                                <table>
                                    <tr>
                                        <td>
                                            <label>Tanggal Mulai</label>
                                            <input
                                                type="date"
                                                name="tanggal_mulai"
                                                class="form-control"
                                                value="<?= htmlspecialchars($tanggalMulai); ?>"
                                            >
                                        </td>

                                        <td>
                                            &nbsp;
                                            <label>Tanggal Akhir</label>
                                            <input
                                                type="date"
                                                name="tanggal_akhir"
                                                class="form-control"
                                                value="<?= htmlspecialchars($tanggalAkhir); ?>"
                                            >
                                        </td>

                                        <td>
                                            <br>
                                            <input
                                                type="submit"
                                                name="cfilter"
                                                value="Tampilkan"
                                                class="btn btn-success"
                                            >
                                            <a href="./?page=laporan_transaksi"
                                               class="btn btn-secondary">
                                                Reset
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            </form>

                            <br>

                            <!-- Ringkasan -->
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="alert alert-primary">
                                        <h5>Total Transaksi</h5>
                                        <h4><?= $totalTransaksi; ?> Transaksi</h4>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="alert alert-success">
                                        <h5>Total Pemasukan</h5>
                                        <h4>
                                            Rp <?= number_format($totalPemasukan, 0, ',', '.'); ?>
                                        </h4>
                                    </div>
                                </div>

                            </div>

                            <button
                                type="button"
                                onclick="cetakLaporan()"
                                class="btn btn-primary mb-3"
                            >
                                <i class="bi bi-printer"></i> Cetak Laporan
                            </button>

                            <!-- Tabel Laporan -->
                            <table class="table table-striped table-bordered table-hover">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>ID Transaksi</th>
                                        <th>Tanggal Transaksi</th>
                                        <th>Pelanggan</th>
                                        <th>Petugas</th>
                                        <th>Jumlah Produk</th>
                                        <th>Total Harga</th>
                                        <th>Metode Pembayaran</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    $a = 0;

                                    foreach ($data as $d) {
                                        $a++;
                                    ?>

                                        <tr>
                                            <td><?= $a; ?></td>

                                            <td><?= $d['id_transaksi']; ?></td>

                                            <td>
                                                <?= date(
                                                    'd-m-Y H:i',
                                                    strtotime($d['tanggal_transaksi'])
                                                ); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $d['nama_pelanggan'] ?? 'Pelanggan Umum'
                                                ); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $d['nama_petugas'] ?? '-'
                                                ); ?>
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
                                                    <span class="badge bg-primary">QRIS</span>
                                                <?php } else { ?>
                                                    <span class="badge bg-success">Tunai</span>
                                                <?php } ?>
                                            </td>
                                        </tr>

                                    <?php } ?>

                                    <?php if ($a == 0) { ?>
                                        <tr>
                                            <td colspan="8" align="center">
                                                Tidak ditemukan data transaksi.
                                            </td>
                                        </tr>
                                    <?php } else { ?>
                                        <tr>
                                            <td colspan="8" align="center">
                                                Ditemukan
                                                <font color="green"><?= $a; ?></font>
                                                data transaksi.
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                        <!-- /.card-body -->

                        <div class="card-footer"></div>

                        <!-- /.card-footer -->

                    </div>
                    <!--end::Card-->

                </div>
            </div>

        </div>
    </div>
    <!--end::App Content-->

</main>
