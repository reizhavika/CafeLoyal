
<?php

$tanggalMulai = $_POST['tanggal_mulai'] ?? '';
$tanggalAkhir = $_POST['tanggal_akhir'] ?? '';

$where = "";

if (!empty($tanggalMulai) && !empty($tanggalAkhir)) {
    $mulai = addslashes($tanggalMulai);
    $akhir = addslashes($tanggalAkhir);

    $where = "WHERE DATE(penukaran.tanggal_penukaran)
              BETWEEN '$mulai' AND '$akhir'";
} elseif (!empty($tanggalMulai)) {
    $mulai = addslashes($tanggalMulai);

    $where = "WHERE DATE(penukaran.tanggal_penukaran) >= '$mulai'";
} elseif (!empty($tanggalAkhir)) {
    $akhir = addslashes($tanggalAkhir);

    $where = "WHERE DATE(penukaran.tanggal_penukaran) <= '$akhir'";
}

// Ambil seluruh data penukaran
$data = $db->sql("
    SELECT
        penukaran.*,
        pelanggan.user AS nama_pelanggan,
        petugas.user AS nama_petugas,
        hadiah.nama_hadiah
    FROM penukaran
    LEFT JOIN users AS pelanggan
        ON penukaran.id_pelanggan = pelanggan.id
    LEFT JOIN users AS petugas
        ON penukaran.id_petugas = petugas.id
    LEFT JOIN hadiah
        ON penukaran.id_hadiah = hadiah.id_hadiah
    $where
    ORDER BY penukaran.id_penukaran DESC
");

// Hitung ringkasan
$totalPenukaran = count($data);
$totalDisetujui = 0;
$totalMenunggu = 0;
$totalDitolak = 0;

foreach ($data as $d) {
    if ($d['status_penukaran'] == 'disetujui') {
        $totalDisetujui++;
    } elseif ($d['status_penukaran'] == 'menunggu') {
        $totalMenunggu++;
    } elseif ($d['status_penukaran'] == 'ditolak') {
        $totalDitolak++;
    }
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
                    <h1 class="mb-0 fs-3">Laporan Penukaran</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="./">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Laporan Penukaran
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

            <!--begin::Row-->
            <div class="row">
                <div class="col-12">

                    <!--begin::Card-->
                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">Laporan Penukaran Hadiah</h3>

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
                            <form method="post" action="./?page=laporan_penukaran">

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

                                            <a
                                                href="./?page=laporan_penukaran"
                                                class="btn btn-secondary"
                                            >
                                                Reset
                                            </a>
                                        </td>
                                    </tr>
                                </table>

                            </form>

                            <br>

                            <!-- Ringkasan -->
                            <div class="row">

                                <div class="col-md-3">
                                    <div class="alert alert-primary">
                                        <h5>Total Penukaran</h5>
                                        <h4><?= $totalPenukaran; ?></h4>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="alert alert-success">
                                        <h5>Disetujui</h5>
                                        <h4><?= $totalDisetujui; ?></h4>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="alert alert-warning">
                                        <h5>Menunggu</h5>
                                        <h4><?= $totalMenunggu; ?></h4>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="alert alert-danger">
                                        <h5>Ditolak</h5>
                                        <h4><?= $totalDitolak; ?></h4>
                                    </div>
                                </div>

                            </div>

                            <button
                                type="button"
                                onclick="cetakLaporan()"
                                class="btn btn-primary mb-3"
                            >
                                <i class="bi bi-printer"></i>
                                Cetak Laporan
                            </button>

                            <!-- Tabel Laporan -->
                            <table class="table table-striped table-bordered table-hover">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>ID Penukaran</th>
                                        <th>Nama Pelanggan</th>
                                        <th>Nama Hadiah</th>
                                        <th>Stempel Digunakan</th>
                                        <th>Tanggal Penukaran</th>
                                        <th>Petugas</th>
                                        <th>Status</th>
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

                                            <td>
                                                <?= $d['id_penukaran']; ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $d['nama_pelanggan'] ?? '-'
                                                ); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $d['nama_hadiah'] ?? '-'
                                                ); ?>
                                            </td>

                                            <td>
                                                <?= (int) $d['jumlah_stempel_digunakan']; ?>
                                                Stempel
                                            </td>

                                            <td>
                                                <?= date(
                                                    'd-m-Y H:i',
                                                    strtotime($d['tanggal_penukaran'])
                                                ); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    $d['nama_petugas'] ?? '-'
                                                ); ?>
                                            </td>

                                            <td>
                                                <?php if ($d['status_penukaran'] == 'menunggu') { ?>

                                                    <span class="badge bg-warning">
                                                        Menunggu
                                                    </span>

                                                <?php } elseif ($d['status_penukaran'] == 'disetujui') { ?>

                                                    <span class="badge bg-success">
                                                        Disetujui
                                                    </span>

                                                <?php } else { ?>

                                                    <span class="badge bg-danger">
                                                        Ditolak
                                                    </span>

                                                <?php } ?>
                                            </td>
                                        </tr>

                                    <?php } ?>

                                    <?php if ($a == 0) { ?>

                                        <tr>
                                            <td colspan="8" align="center">
                                                Tidak ditemukan data penukaran.
                                            </td>
                                        </tr>

                                    <?php } else { ?>

                                        <tr>
                                            <td colspan="8" align="center">
                                                Ditemukan
                                                <font color="green"><?= $a; ?></font>
                                                data penukaran.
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
            <!--end::Row-->

        </div>
    </div>
    <!--end::App Content-->

</main>
