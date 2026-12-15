
<?php
session_start();
error_reporting(0);

require_once 'config.php';
$db = new Database();

$pesan = '';
$jenisPesan = '';

if (isset($_POST['csimpan'])) {

    $tuser = trim($_POST['tuser']);
    $tpass = $_POST['tpass'];
    $tkonfirmasi = $_POST['tkonfirmasi'];

    if (empty($tuser) || empty($tpass) || empty($tkonfirmasi)) {

        $pesan = "Semua data wajib diisi!";
        $jenisPesan = "danger";

    } elseif (strlen($tpass) < 6) {

        $pesan = "Password minimal 6 karakter!";
        $jenisPesan = "danger";

    } elseif ($tpass != $tkonfirmasi) {

        $pesan = "Konfirmasi password tidak sesuai!";
        $jenisPesan = "danger";

    } else {

        // Cari username pelanggan
        $data = $db->get("users", [
            'user' => $tuser,
            'role' => 'pelanggan'
        ]);

        if ($data) {

            // Ubah password
            $simpan = $db->save("users", [
                'pass' => md5($tpass)
            ], [
                'id' => $data['id']
            ]);

            if ($simpan) {

                echo "<script>
                    alert('Password berhasil diubah! Silakan login.');
                    window.location.assign('./');
                </script>";
                exit;

            } else {

                $pesan = "Password gagal diubah!";
                $jenisPesan = "danger";

            }

        } else {

            $pesan = "Username tidak ditemukan!";
            $jenisPesan = "danger";

        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Lupa Password | CafeLoyal</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="./assets/css/adminlte.css">

</head>

<body class="login-page bg-body-secondary">

    <main class="login-box">

        <h1 class="login-logo">
            <a href="./">
                <b>Cafe</b>Loyal
            </a>
        </h1>

        <div class="card">

            <div class="card-body login-card-body">

                <p class="login-box-msg">
                    Atur Ulang Password Anda
                </p>

                <?php if (!empty($pesan)) { ?>

                    <div class="alert alert-<?= $jenisPesan; ?>">
                        <?= htmlspecialchars($pesan); ?>
                    </div>

                <?php } ?>

                <form action="" method="post">

                    <!-- Username -->
                    <div class="input-group mb-3">

                        <input
                            type="text"
                            name="tuser"
                            class="form-control"
                            placeholder="Username"
                            value="<?= htmlspecialchars($_POST['tuser'] ?? ''); ?>"
                            required>

                        <div class="input-group-text">
                            <span class="bi bi-person"></span>
                        </div>

                    </div>

                    <!-- Password Baru -->
                    <div class="input-group mb-3">

                        <input
                            type="password"
                            name="tpass"
                            class="form-control"
                            placeholder="Password Baru"
                            required>

                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>

                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="input-group mb-3">

                        <input
                            type="password"
                            name="tkonfirmasi"
                            class="form-control"
                            placeholder="Konfirmasi Password Baru"
                            required>

                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>

                    </div>

                    <!-- Tombol Ubah Password -->
                    <div class="d-grid gap-2">

                        <input
                            type="submit"
                            name="csimpan"
                            value="Ubah Password"
                            class="btn btn-primary">

                    </div>

                </form>

                <p class="mt-3 mb-0 text-center">
                    <a href="./">Kembali ke Login</a>
                </p>

            </div>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>

    <script src="./assets/js/adminlte.js"></script>

</body>

</html>
