<?php
$page_aktif = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezeki Berkah Utama Group</title>
    <link rel="stylesheet" href="css/style.css?v=<?= time(); ?>">
</head>
<body>
    <nav class="navbar <?= ($page_aktif != 'home') ? 'navbar-halaman-lain' : ''; ?>">
        <div class="logo">
            <img src="gambar/logo-rezeki.png" alt="Logo Rezeki Berkah"> 
            <h2>Rezeki Berkah</h2>
        </div>
        <ul class="nav-menu">
            <li>
                <a href="index.php?page=home" class="<?= ($page_aktif == 'home') ? 'active' : ''; ?>">Beranda</a>
            </li>
            <li>
                <a href="index.php?page=tentang" class="<?= ($page_aktif == 'tentang') ? 'active' : ''; ?>">Tentang Kami</a>
            </li>
            <li>
                <a href="index.php?page=layanan" class="<?= ($page_aktif == 'layanan' || $page_aktif == 'detail_layanan') ? 'active' : ''; ?>">Layanan</a>
            </li>
            <li>
                <a href="index.php?page=portofolio" class="<?= ($page_aktif == 'portofolio' || $page_aktif == 'portofolio') ? 'active' : ''; ?>">Portofolio</a>
            </li>
            <li>
                <a href="index.php?page=cek_status" class="<?= ($page_aktif == 'cek_status') ? 'active' : ''; ?>">Lacak Proyek</a>
            </li>
        </ul>
        <a href="index.php?page=permintaan_jasa" class="btn-navbar">Ajukan Jasa</a>
    </nav>