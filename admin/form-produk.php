<?php

$id=$_GET['id'];

//cari dari tbl pengumuman berdasarkan id=$id
if(!empty($id)){
$data=$db->get("produk",['id_produk'=>$id]);
}
//var_dump($data);
//exit;


if($_POST['csimpan']){
    $nama_produk = $_POST['tnama_produk'];
    $deskripsi = $_POST['tdeskripsi'];
    $harga = $_POST['tharga'];
    $stok = $_POST['tstok'];
    $status = $_POST['tstatus'];

    $tfile=$_FILES['tfile'];
    $namafile=basename($tfile['name']);
    $ukuran=number_format($tfile['size']/1024); // KB
    $tipefile=$tfile['type'];

    if(empty($namafile)){
      $namafile=$data['gambar'] ?? '';
    }



  // echo "($namafile,$ukuran,$tipefile)";

  // //jpg, jpeg, png
  // if($tipefile!="image/jpg" && $tipefile!="image/jpeg" && $tipefile!="image/png"){
  //   $error="lampiran harus file gambar (jpg/jpeg/png)";
  // }

  // // max 500KB
  // if($ukuran>500){
  //   $error="ukuran file max 500KB, file anda terlalu besar";
  // }

  //exit;


  //if($error==""){

  if(empty($id)){
    $db->insert("produk",[
            'nama_produk' => $nama_produk,
            'deskripsi' => $deskripsi,
            'harga' => $harga,
            'stok' => $stok,
            'status' => $status,
            'gambar' => $namafile
    ]);
  }else{

    if($data['gambar']!=""){
      unlink("../assets/img2/$data[gambar]");
    }
    $db->save("pengumuman",[
            'nama_produk' => $nama_produk,
            'deskripsi' => $deskripsi,
            'harga' => $harga,
            'stok' => $stok,
            'status' => $status,
            'gambar' => $namafile
    ],['id_produk'=>$id]);
  }

  if(!empty($namafile)){
    move_uploaded_file($tfile['tmp_name'], "../assets/img2/$namafile");
  }

  echo"<script>window.location.assign('./?page=produk');</script>";

  // }else{
  //   echo "<script>alert('$error');</script>";
  // }
}

?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Tambah Produk</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Produk</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Masukkan data dengan benar</h3>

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
<form method="post" action="#" enctype="multipart/form-data">
  <table>
     <tr><td>Nama Produk</td><td>
      <input type="text" name="tnama_produk" class="form-control" value="<?=$data['nama_produk'] ?? '';?>" required>
    </td></tr>
    <tr><td>Deskripsi</td><td>
      <textarea class="form-control" name="tdeskripsi"><?=$data['deskripsi'] ?? '';?></textarea>
    </td></tr>
<tr><td>Harga</td><td>
      <input type="number" name="tharga" class="form-control" value="<?=$data['harga'] ?? '';?>" required>
    </td></tr>
      <tr><td>Stok</td><td>
      <input type="number" name="tstok" class="form-control" value="<?=$data['stok'] ?? '';?>" required>
    </td></tr>
    <tr><td>Status</td><td>
      <select name="tstatus" class="form-control">
        <option value="tersedia" <?=($data['status'] ?? '') == 'tersedia' ? 'selected' : '';?>>Tersedia</option>
        <option value="habis" <?=($data['status'] ?? '') == 'habis' ? 'selected' : '';?>>Habis</option>
      </select>
    </td></tr>
      <tr><td>Gambar Produk</td><td>
      <input type="file" name="tfile" class="form-control" accept="image/*">
    </td></tr>

    <tr><td></td><td>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
    </td></tr>
  </table>
</form>
<?php

if($data['gambar']!=""){
  echo"<img src='../assets/img2/$data[gambar]' height='100' width='150'>";
}

?>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer"></div>
                  <!-- /.card-footer -->
                </div>
                <!--end::Card-->
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>