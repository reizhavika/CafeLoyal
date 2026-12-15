<?php

// Total transaksi hari ini
$dataTransaksi = $db->sql("
    SELECT COUNT(*) AS total
    FROM transaksi
    WHERE DATE(tanggal_transaksi) = CURDATE()
");

// Total penukaran hadiah
$dataPenukaran = $db->sql("
    SELECT COUNT(*) AS total
    FROM penukaran
");

?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Selamat Datang di CafeLoyal</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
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

              <!-- Total Transaksi Hari Ini -->
              <div class="col-lg-6 col-12">
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3><?= $dataTransaksi[0]['total']; ?></h3>
                    <p>Transaksi Hari Ini</p>
                  </div>
                  <div class="small-box-icon">
                    <i class="bi bi-cart-check"></i>
                  </div>
                  <a href="./?page=riwayat_transaksi" class="small-box-footer">
                    Lihat Riwayat <i class="bi bi-arrow-right-circle"></i>
                  </a>
                </div>
              </div>

              <!-- Total Penukaran -->
              <div class="col-lg-6 col-12">
                <div class="small-box text-bg-danger">
                  <div class="inner">
                    <h3><?= $dataPenukaran[0]['total']; ?></h3>
                    <p>Total Penukaran Hadiah</p>
                  </div>
                  <div class="small-box-icon">
                    <i class="bi bi-gift"></i>
                  </div>
                  <a href="./?page=riwayat_penukaran" class="small-box-footer">
                    Lihat Penukaran <i class="bi bi-arrow-right-circle"></i>
                  </a>
                </div>
              </div>

            </div>
            <!--end::Row-->

            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Informasi Dashboard Petugas</h3>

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
                    Selamat datang di Dashboard Petugas CafeLoyal.
                    Silakan kelola transaksi pelanggan dan penukaran hadiah
                    melalui menu yang tersedia.
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer">
                    CafeLoyal - Sistem Informasi Loyalitas Pelanggan
                  </div>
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