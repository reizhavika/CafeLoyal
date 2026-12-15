
<?php

$pesanTransaksi = '';
$jenisPesan = 'danger';

// PROSES SIMPAN TRANSAKSI
if (isset($_POST['csimpan'])) {

    $idPelanggan = (int) ($_POST['id_pelanggan'] ?? 0);
    $idPetugas = (int) ($_SESSION['petugas'] ?? 0);
    $metode = $_POST['metode_pembayaran'] ?? '';

    $idProduk = $_POST['id_produk'] ?? [];
    $jumlahProduk = $_POST['jumlah'] ?? [];

    try {

        // Validasi pelanggan hanya jika pembeli merupakan member
        if ($idPelanggan > 0) {

            $pelangganTerpilih = $db->get('users', [
                'id' => $idPelanggan
            ]);

            if (
                !$pelangganTerpilih ||
                $pelangganTerpilih['role'] != 'pelanggan'
            ) {
                throw new Exception('Pelanggan tidak valid!');
            }
        }

        // Validasi petugas yang sedang login
        $petugasLogin = $db->get('users', [
            'id' => $idPetugas
        ]);

        if (
            !$petugasLogin ||
            $petugasLogin['role'] != 'petugas'
        ) {
            throw new Exception('Session petugas tidak valid. Silakan login kembali!');
        }

        // Validasi metode pembayaran
        if (!in_array($metode, ['QRIS', 'Tunai'], true)) {
            throw new Exception('Metode pembayaran tidak valid!');
        }

        // Validasi keranjang
        if (
            empty($idProduk) ||
            count($idProduk) != count($jumlahProduk)
        ) {
            throw new Exception('Keranjang belanja masih kosong!');
        }

        // Gabungkan produk yang ID-nya sama
        $keranjangDatabase = [];

        foreach ($idProduk as $i => $id) {

            $id = (int) $id;
            $jumlah = (int) $jumlahProduk[$i];

            if ($id <= 0 || $jumlah <= 0) {
                throw new Exception('Data produk atau jumlah tidak valid!');
            }

            if (!isset($keranjangDatabase[$id])) {
                $keranjangDatabase[$id] = 0;
            }

            $keranjangDatabase[$id] += $jumlah;
        }

        // Ambil harga dan stok dari database
        $detailProduk = [];
        $totalHarga = 0;

        foreach ($keranjangDatabase as $id => $jumlah) {

            $produk = $db->get('produk', [
                'id_produk' => $id
            ]);

            if (!$produk) {
                throw new Exception('Produk tidak ditemukan!');
            }

            if (
                $produk['status'] != 'tersedia' ||
                $produk['stok'] < $jumlah
            ) {
                throw new Exception(
                    'Stok produk ' . $produk['nama_produk'] . ' tidak mencukupi!'
                );
            }

            $harga = (float) $produk['harga'];
            $subtotal = $harga * $jumlah;

            $totalHarga += $subtotal;

            $detailProduk[] = [
                'id_produk' => $id,
                'jumlah' => $jumlah,
                'harga' => $harga,
                'subtotal' => $subtotal,
                'stok_lama' => (int) $produk['stok']
            ];
        }

        // Mulai transaksi database
        $db->sql("START TRANSACTION");

        // Simpan transaksi utama
        $simpanTransaksi = $db->insert('transaksi', [
            'id_pelanggan' => ($idPelanggan > 0) ? $idPelanggan : null,
            'id_petugas' => $idPetugas,
            'tanggal_transaksi' => date('Y-m-d H:i:s'),
            'total_harga' => $totalHarga,
            'metode_pembayaran' => $metode
        ]);

        if (!$simpanTransaksi) {
            throw new Exception('Gagal menyimpan transaksi!');
        }

        // Ambil ID transaksi yang baru dibuat
        $hasilID = $db->sql(
            "SELECT LAST_INSERT_ID() AS id_transaksi"
        );

        $idTransaksi = (int) $hasilID[0]['id_transaksi'];

        if ($idTransaksi <= 0) {
            throw new Exception('ID transaksi tidak ditemukan!');
        }

        // Simpan detail transaksi dan kurangi stok
        foreach ($detailProduk as $item) {

            $simpanDetail = $db->insert('detail_transaksi', [
                'id_transaksi' => $idTransaksi,
                'id_produk' => $item['id_produk'],
                'jumlah' => $item['jumlah'],
                'harga' => $item['harga'],
                'subtotal' => $item['subtotal']
            ]);

            if (!$simpanDetail) {
                throw new Exception('Gagal menyimpan detail transaksi!');
            }

            // Kurangi stok produk
            $stokBaru = $item['stok_lama'] - $item['jumlah'];

            $statusBaru = ($stokBaru > 0) ? 'tersedia' : 'habis';

            $updateStok = $db->save('produk', [
                'stok' => $stokBaru,
                'status' => $statusBaru
            ], [
                'id_produk' => $item['id_produk']
            ]);

            if (!$updateStok) {
                throw new Exception('Gagal memperbarui stok produk!');
            }
        }

        // Tambahkan satu stempel hanya jika pembeli merupakan member
        if ($idPelanggan > 0) {

            $simpanStempel = $db->insert('stempel', [
                'id_pelanggan' => $idPelanggan,
                'id_transaksi' => $idTransaksi,
                'jumlah_stempel' => 1,
                'tanggal_stempel' => date('Y-m-d H:i:s')
            ]);

            if (!$simpanStempel) {
                throw new Exception('Gagal menambahkan stempel pelanggan!');
            }
        }

        // Jika semuanya berhasil, simpan perubahan
        $db->sql("COMMIT");

        // Redirect dan tampilkan notifikasi
        $statusMember = ($idPelanggan > 0) ? 'ya' : 'tidak';

        echo '<script>
            window.location.href = "./?page=transaksi&status=berhasil&member=' . $statusMember . '";
        </script>';

        exit;

    } catch (Throwable $e) {

        // Batalkan perubahan jika terjadi kegagalan
        try {
            $db->sql("ROLLBACK");
        } catch (Throwable $rollbackError) {
            // Tidak melanjutkan jika rollback juga gagal
        }

        $pesanTransaksi = $e->getMessage();
        $jenisPesan = 'danger';
    }
}

// Notifikasi setelah redirect berhasil
if (isset($_GET['status']) && $_GET['status'] == 'berhasil') {

    if (isset($_GET['member']) && $_GET['member'] == 'ya') {
        $pesanTransaksi = 'Transaksi berhasil disimpan dan 1 stempel telah ditambahkan!';
    } else {
        $pesanTransaksi = 'Transaksi berhasil disimpan. Pembeli bukan member, sehingga tidak mendapatkan stempel.';
    }

    $jenisPesan = 'success';
}

// Ambil data produk dan pelanggan
$data = $db->show('produk');
$pelanggan = $db->show('users');

?>

<main class="app-main">

    <!-- Header -->
    <div class="app-content-header">
        <div class="container-fluid">

            <?php if (!empty($pesanTransaksi)) { ?>
                <div class="alert alert-<?= $jenisPesan; ?> alert-dismissible fade show">
                    <?= htmlspecialchars($pesanTransaksi); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php } ?>

            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Transaksi Penjualan</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="./">Dashboard</a></li>
                        <li class="breadcrumb-item active">Transaksi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten -->
    <div class="app-content">
        <div class="container-fluid">

            <div class="row">

                <!-- Daftar Produk -->
                <div class="col-lg-7">

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Produk</h3>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <?php foreach ($data as $d) {
                                    if ($d['status'] == 'tersedia' && $d['stok'] > 0) {
                                ?>

                                    <div class="col-md-4 mb-3">

                                        <div class="card h-100">

                                            <div class="card-body">

                                                <!-- Nama Produk -->
                                                <h5 class="mb-2">
                                                    <?= htmlspecialchars($d['nama_produk']); ?>
                                                </h5>

                                                <!-- Gambar Produk -->
                                                <?php if (!empty($d['gambar'])) { ?>

                                                    <div class="text-center mb-3">

                                                        <img
                                                            src="../assets/img2/<?= htmlspecialchars($d['gambar']); ?>"
                                                            alt="<?= htmlspecialchars($d['nama_produk']); ?>"
                                                            style="
                                                                width: 100%;
                                                                height: 150px;
                                                                object-fit: contain;
                                                                border-radius: 8px;
                                                            ">

                                                    </div>

                                                <?php } else { ?>

                                                    <div class="text-center mb-3">

                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                             style="height: 150px;">

                                                            <i class="bi bi-image text-secondary"
                                                               style="font-size: 50px;"></i>

                                                        </div>

                                                    </div>

                                                <?php } ?>

                                                <!-- Harga -->
                                                <p class="text-primary fw-bold fs-5 mb-1">
                                                    Rp <?= number_format($d['harga'], 0, ',', '.'); ?>
                                                </p>

                                                <!-- Stok -->
                                                <p class="text-body-secondary mb-2">
                                                    Stok: <?= $d['stok']; ?>
                                                </p>

                                                <!-- Tombol Tambah -->
                                                <button
                                                    type="button"
                                                    class="btn btn-primary btn-sm w-100"
                                                    onclick='tambahProduk(
                                                        <?= json_encode($d['id_produk']); ?>,
                                                        <?= json_encode($d['nama_produk']); ?>,
                                                        <?= json_encode($d['harga']); ?>,
                                                        <?= json_encode($d['stok']); ?>
                                                    )'>

                                                    <i class="bi bi-plus-circle"></i>
                                                    Tambah

                                                </button>

                                            </div>

                                        </div>

                                    </div>

                                <?php
                                    }
                                } ?>

                            </div>
                        </div>
                    </div>

                </div>

                <!-- Keranjang Belanja -->
                <div class="col-lg-5">

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="bi bi-cart3"></i>
                                Keranjang Belanja
                            </h3>
                        </div>

                        <div class="card-body">

                            <form method="post" id="formTransaksi">

                                <!-- Pilihan Pelanggan -->
                                <div class="mb-3">
                                    <label class="form-label">Pilih Pelanggan</label>

                                    <select name="id_pelanggan" class="form-select">
                                        <option value="">Pelanggan Umum (Bukan Member)</option>

                                        <?php foreach ($pelanggan as $p) {
                                            if ($p['role'] == 'pelanggan') {
                                        ?>
                                            <option value="<?= $p['id']; ?>">
                                                <?= htmlspecialchars($p['user']); ?>
                                            </option>
                                        <?php
                                            }
                                        } ?>
                                    </select>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Produk</th>
                                                <th>Harga</th>
                                                <th>Jumlah</th>
                                                <th>Subtotal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody id="isiKeranjang">
                                            <tr>
                                                <td colspan="5" class="text-center">
                                                    Belum ada produk dipilih
                                                </td>
                                            </tr>
                                        </tbody>

                                    </table>
                                </div>

                                <hr>

                                <!-- Pilihan Metode Pembayaran -->
                                <div class="mb-3">
                                    <label class="form-label">Metode Pembayaran</label>

                                    <select name="metode_pembayaran" class="form-select" required>
                                        <option value="">-- Pilih Metode Pembayaran --</option>
                                        <option value="QRIS">QRIS</option>
                                        <option value="Tunai">Tunai</option>
                                    </select>
                                </div>

                                <div class="alert alert-primary">
                                    <small>Total Pembayaran</small>
                                    <h3 class="mb-0" id="totalPembayaran">
                                        Rp 0
                                    </h3>
                                </div>

                                <button
                                    type="submit"
                                    name="csimpan"
                                    class="btn btn-success w-100"
                                    id="btnProses"
                                    disabled>

                                    <i class="bi bi-check-circle"></i>
                                    Proses Transaksi

                                </button>

                            </form>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

</main>

<script>
let keranjang = [];

function formatRupiah(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}

function escapeHTML(teks) {
    return String(teks).replace(/[&<>"']/g, function (karakter) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[karakter];
    });
}

// Menambahkan produk ke keranjang
function tambahProduk(id, nama, harga, stok) {

    let produk = keranjang.find(item => item.id == id);

    if (produk) {

        if (produk.jumlah >= produk.stok) {
            alert('Jumlah melebihi stok tersedia!');
            return;
        }

        produk.jumlah++;

    } else {

        keranjang.push({
            id: id,
            nama: nama,
            harga: Number(harga),
            stok: Number(stok),
            jumlah: 1
        });

    }

    tampilkanKeranjang();
}

// Mengubah jumlah produk
function ubahJumlah(id, jumlah) {

    let produk = keranjang.find(item => item.id == id);

    if (!produk) return;

    jumlah = parseInt(jumlah);

    if (isNaN(jumlah) || jumlah < 1) {
        jumlah = 1;
    }

    if (jumlah > produk.stok) {
        jumlah = produk.stok;
        alert('Jumlah melebihi stok tersedia!');
    }

    produk.jumlah = jumlah;

    tampilkanKeranjang();
}

// Menghapus produk dari keranjang
function hapusProduk(id) {

    keranjang = keranjang.filter(item => item.id != id);

    tampilkanKeranjang();
}

// Menampilkan keranjang
function tampilkanKeranjang() {

    let isi = document.getElementById('isiKeranjang');
    let total = 0;

    isi.innerHTML = '';

    if (keranjang.length === 0) {

        isi.innerHTML = `
            <tr>
                <td colspan="5" class="text-center">
                    Belum ada produk dipilih
                </td>
            </tr>
        `;

    }

    keranjang.forEach(item => {

        let subtotal = item.harga * item.jumlah;

        total += subtotal;

        isi.innerHTML += `
            <tr>
                <td>${escapeHTML(item.nama)}</td>

                <td>${formatRupiah(item.harga)}</td>

                <td>
                    <input
                        type="number"
                        class="form-control"
                        min="1"
                        max="${item.stok}"
                        value="${item.jumlah}"
                        onchange="ubahJumlah(${Number(item.id)}, this.value)"
                        style="width: 75px">
                </td>

                <td>${formatRupiah(subtotal)}</td>

                <td>
                    <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        onclick="hapusProduk(${Number(item.id)})">

                        <i class="bi bi-trash"></i>

                    </button>
                </td>
            </tr>
        `;
    });

    document.getElementById('totalPembayaran').innerText =
        formatRupiah(total);

    document.getElementById('btnProses').disabled =
        keranjang.length === 0;

    // Membuat input tersembunyi untuk dikirim ke PHP
    let form = document.getElementById('formTransaksi');

    document.querySelectorAll('.input-keranjang').forEach(input => {
        input.remove();
    });

    keranjang.forEach(item => {

        let inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = 'id_produk[]';
        inputId.value = item.id;
        inputId.className = 'input-keranjang';

        let inputJumlah = document.createElement('input');
        inputJumlah.type = 'hidden';
        inputJumlah.name = 'jumlah[]';
        inputJumlah.value = item.jumlah;
        inputJumlah.className = 'input-keranjang';

        form.appendChild(inputId);
        form.appendChild(inputJumlah);

    });
}

// Memastikan keranjang tidak kosong
document.getElementById('formTransaksi').addEventListener('submit', function(e) {

    if (keranjang.length === 0) {
        e.preventDefault();
        alert('Pilih produk terlebih dahulu!');
    }

});
</script>
