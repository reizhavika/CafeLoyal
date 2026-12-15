
<script>
  function konfirmasi(id) {

    if (confirm("Apakah data akan dihapus") == true) {
      window.location.assign("./?page=hapus-hadiah&id=" + id);
    }
  }
</script>

<?php
$tcari = $_POST['tcari'] ?? '';
?>

<main class="app-main">

    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">

            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Data Hadiah</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Data Hadiah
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
                            <h3 class="card-title">Data Hadiah</h3>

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

                            <form method="post" action="#">

                                <table>
                                    <tr>
                                        <td>
                                            <a href="./?page=hadiah" class="btn btn-primary">
                                                Tambah
                                            </a>
                                        </td>

                                        <td>
                                            <input
                                                type="text"
                                                name="tcari"
                                                class="form-control"
                                                placeholder="Cari nama hadiah"
                                                value="<?= htmlspecialchars($tcari); ?>">
                                        </td>

                                        <td>
                                            <input
                                                type="submit"
                                                name="ccari"
                                                value="Cari"
                                                class="btn btn-success">
                                        </td>
                                    </tr>
                                </table>

                            </form>

                            <table class="table table-striped table-bordered table-hover">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Hadiah</th>
                                        <th>Deskripsi</th>
                                        <th>Jumlah Stok</th>
                                        <th>Status</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>

                                <?php

                                if (empty($tcari)) {

                                    $data = $db->show("hadiah");

                                } else {

                                    $kataKunci = addslashes($tcari);

                                    $data = $db->sql("
                                        SELECT * FROM hadiah
                                        WHERE nama_hadiah LIKE '%$kataKunci%'
                                    ");

                                }

                                $a = 0;

                                foreach ($data as $d) {

                                    $a++;

                                    echo "<tr>

                                        <td>$a</td>

                                        <td>
                                            <strong>" . htmlspecialchars($d['nama_hadiah']) . "</strong>
                                            <br>";

                                    if (!empty($d['gambar'])) {

                                        echo "
                                            <a href='../assets/img2/" . htmlspecialchars($d['gambar']) . "' target='_blank'>
                                                <img
                                                    src='../assets/img2/" . htmlspecialchars($d['gambar']) . "'
                                                    width='100'
                                                    height='100'
                                                    style='object-fit:cover; margin-top:5px;'>
                                            </a>
                                        ";

                                    } else {

                                        echo "
                                            <br>
                                            <small class='text-muted'>No Picture!</small>
                                        ";

                                    }

                                    echo "
                                        </td>

                                        <td>" . htmlspecialchars($d['deskripsi'] ?? '') . "</td>

                                        <td>" . (int)$d['jumlah_stok'] . "</td>

                                        <td>" . htmlspecialchars($d['status']) . "</td>

                                        <td>
                                            <a href='./?page=hadiah&id=" . (int)$d['id_hadiah'] . "'
                                                class='btn btn-warning btn-sm'>Edit</a>

                                            <a href='javascript:konfirmasi(" . (int)$d['id_hadiah'] . ")'
                                                class='btn btn-danger btn-sm'>Hapus</a>
                                        </td>

                                    </tr>";

                                }

                                if ($a == 0) {

                                    echo "<tr>
                                        <td colspan='6' align='center'>
                                            Tidak ditemukan data berdasarkan kata kunci
                                            <font color='red'>" . htmlspecialchars($tcari) . "</font>
                                        </td>
                                    </tr>";

                                } else {

                                    if (!empty($tcari)) {

                                        echo "<tr>
                                            <td colspan='6' align='center'>
                                                Ditemukan <font color='green'>$a</font>
                                                data berdasarkan kata kunci
                                                <font color='green'>" . htmlspecialchars($tcari) . "</font>
                                            </td>
                                        </tr>";

                                    } else {

                                        echo "<tr>
                                            <td colspan='6' align='center'>
                                                Ditemukan <font color='green'>$a</font> data.
                                            </td>
                                        </tr>";

                                    }

                                }

                                ?>

                            </table>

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
