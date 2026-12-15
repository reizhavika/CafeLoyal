<?php
require_once '../config.php';

$db = new Database();

$data = $db->show('users');
?>

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-sm-6">
            <h3 class="mt-2">Data Pelanggan</h3>
        </div>

        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end mt-2">
                <li class="breadcrumb-item">
                    <a href="./?page=dashboard" class="text-decoration-none">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">
                    Data Pelanggan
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
                        <th>Username</th>
                        <th>Role</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    foreach ($data as $d) {
                        if ($d['role'] == 'pelanggan') {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($d['user']); ?></td>
                            <td><?= htmlspecialchars($d['role']); ?></td>
                        </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>