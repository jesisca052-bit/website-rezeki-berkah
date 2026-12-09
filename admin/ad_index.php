<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ad_login.php");
    exit();
}
$page = $_GET['page'] ?? 'beranda';

switch ($page) {
    case 'layanan':
        $file = 'modLayanan/dt_layanan.php';
        break;
    case 'tambahlayanan':
        $file = 'modLayanan/tambahlayanan.php';
        break;
    case 'editlayanan':
        $file = 'modLayanan/editlayanan.php';
        break;
    case 'hapuslayanan':
        $file = 'modLayanan/hapuslayanan.php';
        break;
    case 'portofolio':
        $file = 'modPortofolio/dt_portofolio.php';
        break;
    case 'tambahportofolio':
        $file = 'modPortofolio/tambahportofolio.php';
        break;
    case 'ubahportofolio':
        $file = 'modPortofolio/ubahportofolio.php';
        break;
    case 'hapusportofolio':
        $file = 'modPortofolio/hapusportofolio.php';
        break;
    case 'permintaan':
        $file = 'modpermintaan/dt_permintaan.php';
        break;
    case 'tambahpermintaan':
        $file = 'modpermintaan/tambahpermintaan.php';
        break;
    case 'ubahpermintaan':
        $file = 'modpermintaan/ubahpermintaan.php';
        break;
    case 'hapuspermintaan':
        $file = 'modpermintaan/hapuspermintaan.php';
        break;
    case 'testimoni':
        $file = 'modUlasan/ad_testimoni.php';
        break;
    case 'hapusulasan':
        $file = 'modUlasan/hapusulasan.php';
        break;
    case 'laporan':
        $file = 'ad_laporan.php';
        break;
    case 'logout':
        header("Location: ad_logout.php");
        exit();
    default:
        $file = 'ad_beranda.php';
        break;
}
require 'ad_sidebar.php';
require $file;

?>
<div id="popupLogout" class="konfirmasi-overlay">
    <div class="konfirmasi-box">
        <div class="konfirmasi-icon">!</div>
        <h3>Konfirmasi Logout</h3>
        <p>Apakah kamu yakin ingin keluar dari panel admin?</p>
        <div class="konfirmasi-actions">
            <button type="button" onclick="tutupLogout()" class="btn-batal-popup">
                Batal
            </button>
            <button type="button" onclick="lanjutLogout()" class="btn-hapus-popup">
                Ya, Logout
            </button>
        </div>
    </div>
</div>
<script>
    function konfirmasiLogout(event) {
        event.preventDefault();
        document.getElementById('popupLogout').classList.add('aktif');
    }
    function tutupLogout() {
        document.getElementById('popupLogout').classList.remove('aktif');
    }
    function lanjutLogout() {
        window.location.href = 'ad_index.php?page=logout';
    }
</script>
