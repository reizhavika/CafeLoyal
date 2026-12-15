
<?php
$idPelanggan = (int) $_SESSION['pelanggan'];

$pesan = '';
$jenisPesan = 'info';

// PROSES PENGAJUAN PENUKARAN HADIAH
if (isset($_POST['ctukar'])) {

    $idHadiah = (int) ($_POST['id_hadiah'] ?? 0);

    // Ambil data hadiah
    $dataPilihan = $db->get("hadiah", [
        'id_hadiah' => $idHadiah
    ]);

    if (empty($dataPilihan)) {

        $pesan = 'Hadiah tidak ditemukan.';
        $jenisPesan = 'danger';

    } else {

        $kebutuhanStempel = (int) $dataPilihan['stempel_dibutuhkan'];

        // Hitung saldo stempel yang sudah disetujui
        $saldo = $db->sql("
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
                ), 0) AS total_digunakan
        ");

        $totalStempel = (int) $saldo[0]['total_stempel'];
        $totalDigunakan = (int) $saldo[0]['total_digunakan'];

        $stempelTersedia = max(0, $totalStempel - $totalDigunakan);

        // Validasi hadiah
        if (
            $dataPilihan['status'] != 'tersedia' ||
            (int) $dataPilihan['jumlah_stok'] <= 0
        ) {

            $pesan = 'Maaf, hadiah tersebut sudah tidak tersedia.';
            $jenisPesan = 'danger';

        } elseif ($stempelTersedia < $kebutuhanStempel) {

            $pesan = 'Stempel kamu belum mencukupi untuk menukarkan hadiah ini.';
            $jenisPesan = 'danger';

        } else {

            // Simpan pengajuan dengan status menunggu
            $simpan = $db->insert("penukaran", [
                'id_pelanggan' => $idPelanggan,
                'id_petugas' => null,
                'id_hadiah' => $idHadiah,
                'tanggal_penukaran' => date('Y-m-d H:i:s'),
                'jumlah_stempel_digunakan' => $kebutuhanStempel,
                'status_penukaran' => 'menunggu'
            ]);

            if ($simpan) {

                echo '<script>
                    window.location.href = "./?page=hadiah&status=berhasil";
                </script>';
                exit;

            } else {

                $pesan = 'Pengajuan penukaran gagal disimpan.';
                $jenisPesan = 'danger';

            }
        }
    }
}

// Pesan setelah pengajuan
if (isset($_GET['status']) && $_GET['status'] == 'berhasil') {
    $pesan = 'Pengajuan penukaran berhasil dikirim. Silakan menunggu konfirmasi dari Petugas.';
    $jenisPesan = 'success';
}

// Ambil data hadiah yang tersedia
$dataHadiah = $db->sql("
    SELECT *
    FROM hadiah
    WHERE status = 'tersedia'
      AND jumlah_stok > 0
    ORDER BY id_hadiah DESC
");

// Hitung jumlah stempel pelanggan
$dataStempel = $db->sql("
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
        ), 0) AS total_digunakan
");

$totalStempel = (int) $dataStempel[0]['total_stempel'];
$totalDigunakan = (int) $dataStempel[0]['total_digunakan'];

$stempelTersedia = max(0, $totalStempel - $totalDigunakan);
?>

<!-- Header Konten -->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Daftar Hadiah</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="./?page=dashboard">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Daftar Hadiah
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Isi Konten -->
<div class="app-content">
    <div class="container-fluid">

        <!-- Pesan -->
        <?php if (!empty($pesan)) { ?>
            <div class="alert alert-<?= $jenisPesan; ?> alert-dismissible fade show">
                <?= htmlspecialchars($pesan); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } ?>

        <!-- Informasi Stempel -->
        <div class="alert alert-info">
            <h5>
                <i class="bi bi-award"></i>
                Informasi Stempel
            </h5>

            Stempel kamu saat ini:
            <strong><?= $stempelTersedia; ?> Stempel</strong>.

            <br>
            Pilih hadiah sesuai jumlah stempel yang kamu miliki.
            Pengajuan akan diperiksa dan dikonfirmasi oleh Petugas.
        </div>

        <!-- Daftar Hadiah -->
        <div class="row">

            <?php if (!empty($dataHadiah)) { ?>

                <?php foreach ($dataHadiah as $h) { ?>

                    <?php
                    $kebutuhanStempel = (int) $h['stempel_dibutuhkan'];
                    $cukupStempel = ($stempelTersedia >= $kebutuhanStempel);
                    ?>

                    <div class="col-md-4 col-sm-6 mb-4">

                        <div class="card h-100 shadow-sm">

                            <!-- Gambar Hadiah -->
                            <div class="text-center p-3">

                                <?php if (!empty($h['gambar'])) { ?>

                                    <img
                                        src="../assets/img2/<?= htmlspecialchars($h['gambar']); ?>"
                                        alt="<?= htmlspecialchars($h['nama_hadiah']); ?>"
                                        class="img-fluid rounded"
                                        style="
                                            width: 100%;
                                            height: 200px;
                                            object-fit: contain;
                                        ">

                                <?php } else { ?>

                                    <i class="bi bi-gift-fill text-warning"
                                       style="font-size: 100px;"></i>

                                <?php } ?>

                            </div>

                            <div class="card-body">

                                <h5 class="text-center fw-bold">
                                    <?= htmlspecialchars($h['nama_hadiah']); ?>
                                </h5>

                                <p class="text-muted text-center">
                                    <?= !empty($h['deskripsi'])
                                        ? htmlspecialchars($h['deskripsi'])
                                        : 'Tidak ada deskripsi hadiah.'; ?>
                                </p>

                                <hr>

                                <div class="d-flex justify-content-between">
                                    <span>Stok Hadiah</span>
                                    <strong>
                                        <?= (int) $h['jumlah_stok']; ?>
                                    </strong>
                                </div>

                                <div class="d-flex justify-content-between mt-2">
                                    <span>Stempel Dibutuhkan</span>
                                    <strong class="text-primary">
                                        <?= $kebutuhanStempel; ?> Stempel
                                    </strong>
                                </div>

                                <div class="text-center mt-3">

                                    <?php if ($cukupStempel) { ?>

                                        <span class="badge bg-success">
                                            Stempel Mencukupi
                                        </span>

                                    <?php } else { ?>

                                        <span class="badge bg-warning text-dark">
                                            Stempel Belum Mencukupi
                                        </span>

                                    <?php } ?>

                                </div>

                                <!-- Tombol Tukar Hadiah -->
                                <form method="post" action="./?page=hadiah" class="mt-3">

                                    <input
                                        type="hidden"
                                        name="id_hadiah"
                                        value="<?= (int) $h['id_hadiah']; ?>">

                                    <button
                                        type="submit"
                                        name="ctukar"
                                        class="btn btn-primary w-100"
                                        <?= !$cukupStempel ? 'disabled' : ''; ?>>

                                        <i class="bi bi-gift"></i>
                                        Tukar Hadiah

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5">

                            <i class="bi bi-gift text-muted"
                               style="font-size: 55px;"></i>

                            <h5 class="mt-3">
                                Belum Ada Hadiah
                            </h5>

                            <p class="text-muted mb-0">
                                Saat ini belum ada hadiah yang tersedia.
                                Silakan kunjungi kembali nanti.
                            </p>

                        </div>
                    </div>
                </div>

            <?php } ?>

        </div>

        <!-- Informasi Penukaran -->
        <div class="card border-primary">
            <div class="card-body">
                <h5>
                    <i class="bi bi-info-circle text-primary"></i>
                    Cara Menukarkan Hadiah
                </h5>

                <ol class="mb-0">
                    <li>Lakukan transaksi pembelian sebagai pelanggan member.</li>
                    <li>Kumpulkan stempel sesuai kebutuhan hadiah.</li>
                    <li>Pilih hadiah dan tekan tombol Tukar Hadiah.</li>
                    <li>Tunggu Petugas memeriksa dan mengonfirmasi pengajuan.</li>
                    <li>Jika disetujui, stempel akan dikurangi sesuai kebutuhan hadiah.</li>
                </ol>
            </div>
        </div>

    </div>
</div>
