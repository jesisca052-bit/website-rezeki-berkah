<?php
session_start();
include '../config/database.php';
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: ad_index.php");
    exit();
}
$pesan_error = "";
    
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($Connect, $_POST['username']);
    $query = mysqli_query(
        $Connect,
        "SELECT * FROM admin WHERE username='$username'"
    );
    $data = mysqli_fetch_assoc($query);
    if ($data && password_verify($_POST['password'], $data['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id']        = $data['id_admin'];
        $_SESSION['admin_nama']      = $data['nama_lengkap'];
        $_SESSION['admin_user']      = $data['username'];
        header("Location: ad_index.php");
        exit();
    } else {
        $pesan_error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Rezeki Berkah</title>
    <link rel="stylesheet" href="../css/style_admin.css">
</head>
<body class="login-page">
<div class="login-box">
    <h2>Panel Admin</h2>
    <p>Rezeki Berkah Utama Group</p>
    <?php if (!empty($pesan_error)): ?>
        <div class="alert-error"><?= $pesan_error; ?></div>
    <?php endif; ?>
    <form action="" method="POST" autocomplete="off">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" autocomplete="off" required autofocus>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" autocomplete="new-password" required>
        </div>
        <button type="submit" name="login" class="btn-login">Masuk ke Panel</button>
    </form>
</div>

</body>
</html>