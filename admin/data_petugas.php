<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-sm-6">
            <h3 class="mt-2">Data Petugas</h3>
        </div>

        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end mt-2">
                <li class="breadcrumb-item">
                    <a href="./?page=dashboard" class="text-decoration-none">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Data Petugas</li>
            </ol>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Data Petugas</h3>
        </div>

        <div class="card-body">

            <!-- Tombol tambah dan pencarian -->
            <form method="post" action="#">
                <table>
                    <tr>
                        <td>
                            <a href="./?page=tambah-petugas" class="btn btn-primary">Tambah</a>
                        </td>
                        <td>
                            <input type="text" name="tcari"
                                class="form-control"
                                placeholder="Cari username"
                                value="<?= htmlspecialchars($tcari); ?>">
                        </td>
                        <td>
                            <input type="submit" name="ccari"
                                value="Cari" class="btn btn-success">
                        </td>
                    </tr>
                </table>
            </form>

            <br>

            <!-- Tabel petugas -->
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <?php
                if (empty($tcari)) {
                    $data = $db->sql("
                        SELECT * FROM users
                        WHERE role = 'petugas'
                    ");
                } else {
                    $cari = addslashes($tcari);
                    $data = $db->sql("
                        SELECT * FROM users
                        WHERE role = 'petugas'
                        AND user LIKE '%$cari%'
                    ");
                }

                $a = 0;

                foreach ($data as $d) {
                    $a++;

                    echo "
                    <tr>
                        <td>$a</td>
                        <td>" . htmlspecialchars($d['user']) . "</td>
                        <td>" . htmlspecialchars($d['role']) . "</td>
                        <td>
                            <a href='./?page=edit-petugas&id=$d[id]'
                                class='btn btn-warning btn-sm'>Edit</a>

                            <a href='javascript:konfirmasi($d[id])'
                                class='btn btn-danger btn-sm'>Hapus</a>
                        </td>
                    </tr>
                    ";
                }

                if ($a == 0) {
                    echo "
                    <tr>
                        <td colspan='4' align='center'>
                            Tidak ditemukan data berdasarkan kata kunci
                            <font color='red'>" . htmlspecialchars($tcari) . "</font>
                        </td>
                    </tr>
                    ";
                } else {
                    echo "
                    <tr>
                        <td colspan='4' align='center'>
                            Ditemukan <font color='green'>$a</font> data.
                        </td>
                    </tr>
                    ";
                }
                ?>
            </table>

        </div>
    </div>
</div>