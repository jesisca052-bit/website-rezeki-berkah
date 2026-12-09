<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = $_GET['page'] ?? 'home';
switch ($page) {
    case 'tentang':
        $file = 'user/us_tentang.php';
        break;
    case 'layanan':
        $file = 'user/us_layanan.php';
        break;
    case 'detail_layanan':
        $file = 'user/us_detail_layanan.php';
        break;
    case 'portofolio':
        $file = 'user/us_portofolio.php';
        break;
    case 'cek_status':
        $file = 'user/us_cek_status.php';
        break;
    case 'permintaan_jasa':
        $file = 'user/us_permintaan_jasa.php';
        break;
    default:
        $file = 'user/us_index.php';
        break;
}
require 'user/us_header.php';
require $file;
require 'user/us_footer.php';


?>