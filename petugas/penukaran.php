
<?php

$pesan = '';
$jenisPesan = 'danger';

$idPetugas = (int) ($_SESSION['petugas'] ?? 0);

// PROSES KONFIRMASI PENUKARAN
if (isset($_POST['ckonfirmasi'])) {

    $idPenukaran = (int) ($_POST['id_penukaran'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';

    // Ambil pengajuan yang masih menunggu
    $pengajuan = $db->get("penukaran", [
        'id_penukaran' => $idPenukaran
    ]);

    if (
        empty($pengajuan) ||
        $pengajuan['status_penukaran'] != 'menunggu'
    ) {

        $pesan = 'Pengajuan tidak ditemukan atau sudah diproses!';

    } elseif ($aksi == 'tolak') {

        // Tolak pengajuan tanpa mengurangi stempel dan stok
        $tolak = $db->save("penukaran", [
            'status_penukaran' => 'ditolak',
            'id_petugas' => $idPetugas
        ], [
            'id_penukaran' => $idPenukaran,
            'status_penukaran' => 'menunggu'
        ]);

        if ($tolak) {

            echo "<script>
                window.location.assign('./?page=penukaran&status=ditolak');
            </script>";
            exit;

        } else {

            $pesan = 'Pengajuan gagal ditolak!';
        }

    } elseif ($aksi == 'setujui') {

        // Mulai transaksi database
        $db->sql("START TRANSACTION");

        // Periksa kembali pengajuan
        $pengajuan = $db->get("penukaran", [
            'id_penukaran' => $idPenukaran
        ]);

        if (
            empty($pengajuan) ||
            $pengajuan['status_penukaran'] != 'menunggu'
        ) {

            $db->sql("ROLLBACK");
            $pesan = 'Pengajuan sudah diproses sebelumnya!';

        } else {

            $idPelanggan = (int) $pengajuan['id_pelanggan'];
            $idHadiah = (int) $pengajuan['id_hadiah'];
            $stempelDibutuhkan = (int) $pengajuan['jumlah_stempel_digunakan'];

            // Ambil data hadiah
            $hadiahData = $db->get("hadiah", [
                'id_hadiah' => $idHadiah
            ]);

            // Periksa jumlah stempel yang diperoleh
            $dataStempel = $db->sql("
                SELECT COALESCE(SUM(jumlah_stempel), 0) AS total_stempel
                FROM stempel
                WHERE id_pelanggan = $idPelanggan
            ");

            // Hitung stempel yang sudah digunakan
            $dataDigunakan = $db->sql("
                SELECT COALESCE(SUM(jumlah_stempel_digunakan), 0) AS total_digunakan
                FROM penukaran
                WHERE id_pelanggan = $idPelanggan
                AND status_penukaran = 'disetujui'
            ");

            $totalStempel = (int) $dataStempel[0]['total_stempel'];
            $totalDigunakan = (int) $dataDigunakan[0]['total_digunakan'];

            $stempelTersedia = max(0, $totalStempel - $totalDigunakan);

            // Validasi pelanggan dan hadiah
            if (empty($hadiahData)) {

                $db->sql("ROLLBACK");
                $pesan = 'Hadiah tidak ditemukan!';

            } elseif (
                (int) $hadiahData['jumlah_stok'] <= 0 ||
                $hadiahData['status'] != 'tersedia'
            ) {

                $db->sql("ROLLBACK");
                $pesan = 'Stok hadiah sudah habis!';

            } elseif ($stempelDibutuhkan <= 0 || $stempelTersedia < $stempelDibutuhkan) {

                $db->sql("ROLLBACK");
                $pesan = 'Stempel pelanggan tidak mencukupi untuk penukaran ini!';

            } else {

                // Hitung stok hadiah baru
                $stokBaru = (int) $hadiahData['jumlah_stok'] - 1;

                $statusHadiah = ($stokBaru > 0) ? 'tersedia' : 'habis';

                // Update status penukaran
                $updatePenukaran = $db->save("penukaran", [
                    'status_penukaran' => 'disetujui',
                    'id_petugas' => $idPetugas
                ], [
                    'id_penukaran' => $idPenukaran,
                    'status_penukaran' => 'menunggu'
                ]);

                // Update stok hadiah
                $updateHadiah = $db->save("hadiah", [
                    'jumlah_stok' => $stokBaru,
                    'status' => $statusHadiah
                ], [
                    'id_hadiah' => $idHadiah
                ]);

                if ($updatePenukaran && $updateHadiah) {

                    $db->sql("COMMIT");

                    echo "<script>
                        window.location.assign('./?page=penukaran&status=disetujui');
                    </script>";
                    exit;

                } else {

                    $db->sql("ROLLBACK");
                    $pesan = 'Konfirmasi penukaran gagal diproses!';
                }
            }
        }

    } else {

        $pesan = 'Pilihan konfirmasi tidak valid!';
    }
}

// AMBIL DAFTAR PENGAJUAN YANG MENUNGGU
$dataPengajuan = $db->sql("
    SELECT
        penukaran.*,
        pelanggan.user AS nama_pelanggan,
        hadiah.nama_hadiah,
        hadiah.gambar,
        hadiah.jumlah_stok

    FROM penukaran

    LEFT JOIN users AS pelanggan
        ON penukaran.id_pelanggan = pelanggan.id

    LEFT JOIN hadiah
        ON penukaran.id_hadiah = hadiah.id_hadiah

    WHERE penukaran.status_penukaran = 'menunggu'

    ORDER BY penukaran.id_penukaran DESC
");

?>

<div class="container-fluid">
         <div class="row">

    <div class="col-sm-6">
        <h3 class="mb-0 mt-2">Permintaan Penukaran Hadiah</h3>
    </div>

   <div class="col-sm-6">
    <ol class="breadcrumb float-sm-end mt-2">
        <li class="breadcrumb-item">
            <a href="./?page=dashboard" class="text-decoration-none">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">
            Penukaran Hadiah
        </li>
    </ol>
    </div>

    </div>

    <!-- Pesan Berhasil -->
    <?php if (isset($_GET['status'])) { ?>

        <?php if ($_GET['status'] == 'disetujui') { ?>

            <div class="alert alert-success">
                Pengajuan berhasil disetujui. Stempel pelanggan dan stok hadiah telah diperbarui.
            </div>

        <?php } elseif ($_GET['status'] == 'ditolak') { ?>

            <div class="alert alert-warning">
                Pengajuan penukaran berhasil ditolak.
            </div>

        <?php } ?>

    <?php } ?>

    <!-- Pesan Kesalahan -->
    <?php if (!empty($pesan)) { ?>
        <div class="alert alert-<?= $jenisPesan; ?>">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">
                Daftar Pengajuan Pelanggan
            </h3>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Hadiah</th>
                        <th>Stempel Dibutuhkan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Opsi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($dataPengajuan)) { ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataPengajuan as $p) { ?>

                            <tr>

                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($p['nama_pelanggan'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?php if (!empty($p['gambar'])) { ?>

                                        <img
                                            src="../assets/img2/<?= htmlspecialchars($p['gambar']); ?>"
                                            width="60"
                                            height="60"
                                            style="object-fit:cover;"
                                            class="rounded mb-1">
                                        <br>

                                    <?php } ?>

                                    <?= htmlspecialchars($p['nama_hadiah'] ?? '-'); ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= (int) $p['jumlah_stempel_digunakan']; ?>
                                        Stempel
                                    </strong>
                                </td>

                                <td>
                                    <?= date(
                                        'd-m-Y H:i',
                                        strtotime($p['tanggal_penukaran'])
                                    ); ?>
                                </td>

                                <td>

                                    <form method="post" action=""
                                          onsubmit="return confirm('Apakah kamu yakin dengan keputusan ini?');">

                                        <input
                                            type="hidden"
                                            name="id_penukaran"
                                            value="<?= (int) $p['id_penukaran']; ?>">

                                        <button
                                            type="submit"
                                            name="ckonfirmasi"
                                            value="1"
                                            class="btn btn-success btn-sm mb-1"
                                            name="aksi"
                                            onclick="this.form.aksi.value='setujui';">

                                            <i class="bi bi-check-circle"></i>
                                            Setujui

                                        </button>

                                        <input type="hidden" name="aksi" value="">

                                        <button
                                            type="submit"
                                            name="ckonfirmasi"
                                            value="1"
                                            class="btn btn-danger btn-sm mb-1"
                                            onclick="this.form.aksi.value='tolak';">

                                            <i class="bi bi-x-circle"></i>
                                            Tolak

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="6" class="text-center py-4">

                                <i class="bi bi-inbox text-muted"
                                   style="font-size: 40px;"></i>

                                <p class="mb-0 mt-2">
                                    Belum ada permintaan penukaran hadiah.
                                </p>

                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
