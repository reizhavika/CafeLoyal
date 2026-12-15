<?php
$p = $_GET['page'] ?? 'dashboard';

switch ($p) {
    case 'pelanggan':
        require_once 'pelanggan.php';
        break;

    case 'petugas':
        require_once 'data_petugas.php';
        break;
    case 'tambah-petugas':
        require_once 'tambah-petugas.php';
        break;

    case 'produk':
        require_once 'produk.php';
        break;

    case 'transaksi':
        require_once 'transaksi.php';
        break;

    case 'stampel':
        require_once 'stampel.php';
        break;

   case 'data-hadiah':
        require_once 'data-hadiah.php';
        break;

    case 'hadiah':
        require_once 'hadiah.php';
        break;

    case 'hapus-hadiah':
    	require_once 'hapus-hadiah.php';
            break;

	case 'tambah-produk':
    	require_once 'form-produk.php';
    break;

	case 'hapus-produk':
    	require_once 'delete-produk.php';
        break;

    case 'tambah-transaksi.php':
        require_once 'form-transaksi.php';
    break;

    case 'laporan_transaksi':
        require_once 'laporan_transaksi.php';
        break;
        
    case 'laporan_penukaran':
        require_once 'laporan_penukaran.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}
?>