
<?php
$p = $_GET['page'] ?? 'dashboard';

switch ($p) {

    case 'stempel':
        require_once 'stempel.php';
        break;
    case 'hadiah':
        require_once 'hadiah.php';
        break;
    case 'riwayat_transaksi':
        require_once 'riwayat_transaksi.php';
        break;
    case 'riwayat_penukaran':
        require_once 'riwayat_penukaran.php';
        break;

    
    default:
        require_once 'dashboard.php';
        break;
}
?>
