<?php

$id = $_GET['id'] ?? '';
$pesan = '';

// Cari data hadiah berdasarkan id_hadiah
if (!empty($id)) {
    $data = $db->get("hadiah", ['id_hadiah' => $id]);
}

// Proses simpan hadiah
if (isset($_POST['csimpan'])) {

    $tnama = $_POST['tnama'];
    $tdeskripsi = $_POST['tdeskripsi'];
    $tstok = (int) $_POST['tstok'];
    $tstempel = (int) $_POST['tstempel'];

    $status = ($tstok > 0) ? 'tersedia' : 'habis';

    // Gambar lama saat edit
    $gambar = $data['gambar'] ?? '';

    // Proses upload gambar
    if (isset($_FILES['tgambar']) && $_FILES['tgambar']['error'] != 4) {

        $namaFile = $_FILES['tgambar']['name'];
        $tmpFile = $_FILES['tgambar']['tmp_name'];
        $ukuranFile = $_FILES['tgambar']['size'];

        $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ekstensi, $ekstensiDiizinkan)) {

            $pesan = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";

        } elseif ($ukuranFile > 2 * 1024 * 1024) {

            $pesan = "Ukuran gambar maksimal 2 MB.";

        } else {

            $folder = __DIR__ . '/../assets/img2/';

            // Buat folder jika belum tersedia
            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            // Nama file dibuat unik
            $gambarBaru = uniqid('hadiah_') . '.' . $ekstensi;

            if (move_uploaded_file($tmpFile, $folder . $gambarBaru)) {

                $gambar = $gambarBaru;

            } else {

                $pesan = "Gagal mengunggah gambar.";

            }
        }
    }

    // Simpan jika tidak ada kesalahan upload
    if (empty($pesan)) {

        if (empty($id)) {

            // Tambah hadiah
            $db->insert("hadiah", [
                'nama_hadiah' => $tnama,
                'deskripsi' => $tdeskripsi,
                'gambar' => $gambar,
                'jumlah_stok' => $tstok,
                'stempel_dibutuhkan' => $tstempel,
                'status' => $status
            ]);

        } else {

            // Edit hadiah
            $db->save("hadiah", [
                'nama_hadiah' => $tnama,
                'deskripsi' => $tdeskripsi,
                'gambar' => $gambar,
                'jumlah_stok' => $tstok,
                'stempel_dibutuhkan' => $tstempel,
                'status' => $status
            ], ['id_hadiah' => $id]);

        }

        echo "<script>window.location.assign('./?page=data-hadiah');</script>";
        exit;
    }
}

?>

<main class="app-main">

    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">

            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">
                        <?= empty($id) ? 'Tambah Hadiah' : 'Edit Hadiah'; ?>
                    </h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="#">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <?= empty($id) ? 'Tambah Hadiah' : 'Edit Hadiah'; ?>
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

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                Masukkan Data Hadiah dengan Benar
                            </h3>

                            <div class="card-tools">
                                <button
                                    type="button"
                                    class="btn btn-tool"
                                    data-lte-toggle="card-collapse"
                                    aria-label="Collapse card">
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-tool"
                                    data-lte-toggle="card-remove"
                                    aria-label="Remove card">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>

                        <!-- /.card-header -->
                        <div class="card-body">

                            <?php if (!empty($pesan)) { ?>
                                <div class="alert alert-danger">
                                    <?= htmlspecialchars($pesan); ?>
                                </div>
                            <?php } ?>

                            <form method="post" action="" enctype="multipart/form-data">

                                <table>

                                    <tr>
                                        <td>Nama Hadiah</td>
                                        <td>
                                            <input
                                                type="text"
                                                name="tnama"
                                                class="form-control"
                                                value="<?= htmlspecialchars($data['nama_hadiah'] ?? $_POST['tnama'] ?? ''); ?>"
                                                required>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Deskripsi</td>
                                        <td>
                                            <textarea
                                                class="form-control"
                                                name="tdeskripsi"
                                                required><?= htmlspecialchars($data['deskripsi'] ?? $_POST['tdeskripsi'] ?? ''); ?></textarea>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Jumlah Stok</td>
                                        <td>
                                            <input
                                                type="number"
                                                name="tstok"
                                                class="form-control"
                                                min="0"
                                                value="<?= htmlspecialchars($data['jumlah_stok'] ?? $_POST['tstok'] ?? '0'); ?>"
                                                required>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Jumlah Stempel yang Dibutuhkan</td>
                                        <td>
                                            <input
                                                type="number"
                                                name="tstempel"
                                                class="form-control"
                                                min="1"
                                                value="<?= htmlspecialchars($data['stempel_dibutuhkan'] ?? $_POST['tstempel'] ?? '5'); ?>"
                                                required>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Gambar Hadiah</td>
                                        <td>

                                            <?php if (!empty($data['gambar'])) { ?>
                                                <div class="mb-2">
                                                    <img
                                                        src="../assets/img2/<?= htmlspecialchars($data['gambar']); ?>"
                                                        width="120"
                                                        height="120"
                                                        style="object-fit:cover;">
                                                </div>
                                            <?php } ?>

                                            <input
                                                type="file"
                                                name="tgambar"
                                                class="form-control"
                                                accept=".jpg,.jpeg,.png,.webp">

                                            <small class="text-muted">
                                                Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                                            </small>

                                        </td>
                                    </tr>

                                    <tr>
                                        <td></td>
                                        <td>
                                            <input
                                                type="submit"
                                                name="csimpan"
                                                value="Simpan"
                                                class="btn btn-primary">
                                        </td>
                                    </tr>

                                </table>

                            </form>

                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer"></div>

                    </div>

                </div>
            </div>

        </div>
    </div>
    <!--end::App Content-->

</main>