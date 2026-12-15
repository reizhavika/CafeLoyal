
<?php
$p = $_GET['page'] ?? 'dashboard';

switch ($p) {

    case 'transaksi':
        require_once 'transaksi.php';
        break;

    case 'riwayat_transaksi':
        require_once 'riwayat_transaksi.php';
        break;
    case 'penukaran':
        require_once 'penukaran.php';
        break;
    case 'riwayat_penukaran':
        require_once 'riwayat_penukaran.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}
?>
