
<?php
$pesan = '';
$jenisPesan = '';

if (isset($_POST['csimpan'])) {
    $tuser = trim($_POST['tuser']);
    $tpass = $_POST['tpass'];
    $tkonfirmasi = $_POST['tkonfirmasi'];

    if (empty($tuser) || empty($tpass) || empty($tkonfirmasi)) {
        $pesan = "Semua data wajib diisi!";
        $jenisPesan = "danger";
    } elseif (strlen($tuser) < 3) {
        $pesan = "Username minimal 3 karakter!";
        $jenisPesan = "danger";
    } elseif (strlen($tpass) < 6) {
        $pesan = "Password minimal 6 karakter!";
        $jenisPesan = "danger";
    } elseif ($tpass != $tkonfirmasi) {
        $pesan = "Konfirmasi password tidak sesuai!";
        $jenisPesan = "danger";
    } elseif ($db->countWhere("users", ['user' => $tuser]) > 0) {
        $pesan = "Username sudah digunakan!";
        $jenisPesan = "danger";
    } else {
        $simpan = $db->insert("users", [
            'user' => $tuser,
            'pass' => md5($tpass),
            'role' => 'petugas'
        ]);

        if ($simpan) {
            echo "<script>
                alert('Akun petugas berhasil ditambahkan!');
                window.location.href='./?page=data_petugas';
            </script>";
            exit;
        } else {
            $pesan = "Data petugas gagal disimpan!";
            $jenisPesan = "danger";
        }
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Tambah Petugas</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="./?page=dashboard" class="text-decoration-none">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="./?page=data_petugas" class="text-decoration-none">Data Petugas</a>
                        </li>
                        <li class="breadcrumb-item active">Tambah Petugas</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Form Tambah Petugas</h3>
                        </div>

                        <div class="card-body">

                            <?php if (!empty($pesan)) { ?>
                                <div class="alert alert-<?= $jenisPesan; ?>">
                                    <?= $pesan; ?>
                                </div>
                            <?php } ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="tuser"
                                        class="form-control"
                                        placeholder="Masukkan username" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="tpass"
                                        class="form-control"
                                        placeholder="Masukkan password" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <input type="password" name="tkonfirmasi"
                                        class="form-control"
                                        placeholder="Ulangi password" required>
                                </div>

                                <button type="submit" name="csimpan"
                                    class="btn btn-primary">Simpan</button>

                                <a href="./?page=data_petugas"
                                    class="btn btn-secondary">Kembali</a>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>
