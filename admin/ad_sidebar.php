<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Rezeki Berkah</title>
    <link rel="stylesheet" href="../css/style_admin.css?v=<?= time(); ?>">
</head>
<body>
    <div class="sidebar">
        <h2>Rezeki Berkah Admin</h2>
<ul>
    <li>
        <a href="ad_index.php?page=beranda"
           class="<?= (!isset($_GET['page']) || $_GET['page'] == 'beranda') ? 'active' : '' ?>">
            Beranda
        </a>
    </li>
    <li>
        <a href="ad_index.php?page=layanan"
           class="<?= (isset($_GET['page']) && $_GET['page'] == 'layanan') ? 'active' : '' ?>">
            Kelola Layanan
        </a>
    </li>
    <li>
        <a href="ad_index.php?page=portofolio"
           class="<?= (isset($_GET['page']) && $_GET['page'] == 'portofolio') ? 'active' : '' ?>">
            Kelola Portofolio
        </a>
    </li>
    <li>
        <a href="ad_index.php?page=permintaan"
           class="<?= (isset($_GET['page']) && $_GET['page'] == 'permintaan') ? 'active' : '' ?>">
            Permintaan Jasa
        </a>
    </li>
    <li>
        <a href="ad_index.php?page=testimoni"
           class="<?= (isset($_GET['page']) && $_GET['page'] == 'testimoni') ? 'active' : '' ?>">
            Kelola Ulasan
        </a>
    </li>
    <li>
    <a href="#" onclick="konfirmasiLogout(event)" style="color: #ef4444;">
        Logout
    </a>
</li>
</ul>
</div>

