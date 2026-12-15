
<script>
  function konfirmasi(id) {
    if(confirm("Apakah data akan dihapus")==true){
      window.location.assign("./?page=hapus-produk&id="+id);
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
                    <h1 class="mb-0 fs-3">produk</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">produk</li>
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
                            <h3 class="card-title">Data Produk</h3>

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
                                <button
                                    type="button"
                                    class="btn btn-tool"
                                    data-lte-toggle="card-remove"
                                    aria-label="Remove card"
                                >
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
                                            <a href="./?page=tambah-produk" class="btn btn-primary">Tambah</a>
                                        </td>
                                        <td>
                                            <input
                                                type="text"
                                                name="tcari"
                                                class="form-control"
                                                placeholder="cari judul"
                                                value="<?= htmlspecialchars($tcari); ?>"
                                            >
                                        </td>
                                        <td>
                                            <input
                                                type="submit"
                                                name="ccari"
                                                value="Cari"
                                                class="btn btn-success"
                                            >
                                        </td>
                                    </tr>
                                </table>
                            </form>

                            <table class="table table-striped table-bordered table-hover">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Produk</th>
                                        <th>Deskripsi</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <?php

                                if (empty($tcari)) {
                                    $data = $db->show("produk");
                                } else {
                                    $cari = addslashes($tcari);
                                    $data = $db->sql("SELECT * FROM produk WHERE nama_produk LIKE '%$cari%'");
                                }

                                $a = 0;

                                foreach ($data as $d) {
                                    $a++;

                                    if ($d['gambar'] != "") {
                                        $gambar = "
                                            <br>
                                            <a href='../assets/img2/$d[gambar]' target='blank'>
                                                <img src='../assets/img2/$d[gambar]' width='100' height='100'>
                                            </a>
                                        ";
                                    } else {
                                        $gambar = "";
                                    }

                                    echo "
                                    <tr>
                                        <td>$a</td>
                                        <td>
                                            $d[nama_produk]
                                            $gambar
                                        </td>
                                        <td>$d[deskripsi]</td>
                                        <td>Rp " . number_format($d['harga'], 0, ',', '.') . "</td>
                                        <td>$d[stok]</td>
                                        <td>$d[status]</td>
                                        <td>
                                            <a href='./?page=tambah-produk&id=$d[id_produk]' class='btn btn-warning btn-sm'>Edit</a>
                                            <a href='javascript:konfirmasi($d[id_produk])' class='btn btn-danger btn-sm'>Hapus</a>
                                        </td>
                                    </tr>
                                    ";
                                }

                                if ($a == 0) {
                                    echo "
                                    <tr>
                                        <td colspan='7' align='center'>
                                            Tidak ditemukan data berdasarkan kata kunci
                                            <font color='red'>$tcari</font>
                                        </td>
                                    </tr>
                                    ";
                                } else {
                                    if (!empty($tcari)) {
                                        echo "
                                        <tr>
                                            <td colspan='7' align='center'>
                                                Ditemukan <font color='green'>$a</font>
                                                data berdasarkan kata kunci
                                                <font color='green'>$tcari</font>
                                            </td>
                                        </tr>
                                        ";
                                    } else {
                                        echo "
                                        <tr>
                                            <td colspan='7' align='center'>
                                                Ditemukan <font color='green'>$a</font> data.
                                            </td>
                                        </tr>
                                        ";
                                    }
                                }

                                ?>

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
