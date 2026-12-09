<?php
if (!isset($Connect)) {
    include __DIR__ . "/../config/database.php";
}

$id_ulasan = (int)($_GET['id'] ?? 0);
$session_id = $_SESSION['my_latest_review_id'] ?? 0;

if ($id_ulasan != $session_id) {
    echo "<script>alert('Anda tidak memiliki hak akses untuk mengedit ulasan ini!'); window.location='index.php?page=home#ulasan';</script>";
    exit();
}

$q = mysqli_query($Connect, "SELECT * FROM testimoni WHERE id_testimoni = $id_ulasan");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>alert('Ulasan tidak ditemukan.'); window.location='index.php?page=home#ulasan';</script>";
    exit();
}
if (isset($_POST['update_ulasan'])) {
    $nama_klien = mysqli_real_escape_string($Connect, $_POST['nama_klien']);
    $layanan    = mysqli_real_escape_string($Connect, $_POST['layanan']);
    $rating     = (int)$_POST['rating'];
    $komentar   = mysqli_real_escape_string($Connect, $_POST['komentar']);

    $update = mysqli_query($Connect, "UPDATE testimoni SET nama_klien='$nama_klien', layanan='$layanan', rating='$rating', komentar='$komentar' WHERE id_testimoni=$id_ulasan");

    if ($update) {
        echo "<script>alert('Ulasan berhasil diperbarui!'); window.location='index.php?page=home#ulasan';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui ulasan.');</script>";
    }
}
?>

<div style="max-width: 600px; margin: 60px auto; padding: 30px; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
    <h2 style="color: #1e293b; margin-bottom: 20px; text-align: center;">Edit Ulasan Anda</h2>
    
    <form action="" method="POST">
        <div style="margin-bottom: 15px;">
            <label style="font-weight: 600; display: block; margin-bottom: 5px; color: #475569;">Nama Anda</label>
            <input type="text" name="nama_klien" value="<?= htmlspecialchars($data['nama_klien']); ?>" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: 600; display: block; margin-bottom: 5px; color: #475569;">Jenis Layanan</label>
            <input type="text" name="layanan" value="<?= htmlspecialchars($data['layanan']); ?>" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: 600; display: block; margin-bottom: 5px; color: #475569;">Rating</label>
            <select name="rating" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; background: white;">
                <option value="5" <?= ($data['rating'] == 5) ? 'selected' : ''; ?>>★★★★★ (5 - Sangat Baik)</option>
                <option value="4" <?= ($data['rating'] == 4) ? 'selected' : ''; ?>>★★★★☆ (4 - Baik)</option>
                <option value="3" <?= ($data['rating'] == 3) ? 'selected' : ''; ?>>★★★☆☆ (3 - Cukup)</option>
                <option value="2" <?= ($data['rating'] == 2) ? 'selected' : ''; ?>>★★☆☆☆ (2 - Kurang)</option>
                <option value="1" <?= ($data['rating'] == 1) ? 'selected' : ''; ?>>★☆☆☆☆ (1 - Buruk)</option>
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; display: block; margin-bottom: 5px; color: #475569;">Komentar / Ulasan</label>
            <textarea name="komentar" rows="4" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; font-family: inherit;"><?= htmlspecialchars($data['komentar']); ?></textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" name="update_ulasan" style="flex: 1; background: #2563eb; color: white; padding: 12px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">Simpan Perubahan</button>
            <a href="index.php?page=home#ulasan" style="flex: 1; background: #e2e8f0; color: #475569; padding: 12px; border-radius: 8px; font-weight: bold; text-decoration: none; text-align: center;">Batal</a>
        </div>
    </form>
</div>