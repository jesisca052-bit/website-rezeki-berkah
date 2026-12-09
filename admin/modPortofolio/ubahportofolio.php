<?php
include '../config/database.php';

$id = $_GET['id'];
$query = mysqli_query($Connect, "SELECT * FROM portofolio WHERE id_portofolio = '$id'");
$data = mysqli_fetch_assoc($query);
if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($Connect, $_POST['judul_proyek']);
    $id_layanan = (int) $_POST['id_layanan'];
    $deskripsi = mysqli_real_escape_string($Connect, $_POST['deskripsi']);
    $id = (int) $_GET['id'];
    $gambar_lama = $data['gambar'] ?? '';
    $gambar_baru = $_FILES['gambar']['name'] ?? '';
    $pakai_gambar_baru = !empty($gambar_baru)
        && ($_FILES['gambar']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK;

    if ($pakai_gambar_baru) {
        $ekstensi = strtolower(pathinfo($gambar_baru, PATHINFO_EXTENSION));
        $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ekstensi, $ekstensi_diizinkan, true)) {
            echo "<script>alert('Format gambar harus JPG, JPEG, PNG, atau WEBP.');</script>";
        } else {
            $nama_file = uniqid('porto_', true) . '.' . $ekstensi;
            $tujuan = '../gambar/' . $nama_file;

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan)) {
                $update = mysqli_query(
                    $Connect,
                    "UPDATE portofolio SET
                        id_layanan = $id_layanan,
                        judul_proyek = '$judul',
                        deskripsi = '$deskripsi',
                        gambar = '$nama_file'
                     WHERE id_portofolio = $id"
                );

                if ($update) {
                    if ($gambar_lama !== '' && is_file('../gambar/' . $gambar_lama)) {
                        unlink('../gambar/' . $gambar_lama);
                    }

                    echo "<script>window.location.href='?page=portofolio&pesan=edit_sukses';</script>";
                    exit;
                } else {
                    if (is_file($tujuan)) {
                        unlink($tujuan);
                    }
                    echo "<script>alert('Gagal memperbarui data portofolio.');</script>";
                }
            } else {
                echo "<script>alert('Gagal mengupload gambar baru.');</script>";
            }
        }
    } else {
        $update = mysqli_query(
            $Connect,
            "UPDATE portofolio SET
                id_layanan = $id_layanan,
                judul_proyek = '$judul',
                deskripsi = '$deskripsi'
             WHERE id_portofolio = $id"
        );

        if ($update) {
            echo "<script>window.location.href='?page=portofolio&pesan=edit_sukses';</script>";
            exit;
        } else {
            echo "<script>alert('Gagal memperbarui data portofolio.');</script>";
        }
    }
}

?>
<div class="content">
    <div class="desc-content">
        <h3>Edit Dokumentasi Portofolio</h3>
        <br>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul Proyek</label>
                <input type="text" name="judul_proyek" class="form-control" value="<?= htmlspecialchars($data['judul_proyek']); ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori Layanan</label>
                <select name="id_layanan" class="form-control" required>
                    <?php 
                    $q_layanan = mysqli_query($Connect, "SELECT * FROM layanan");
                    while($l = mysqli_fetch_assoc($q_layanan)){
                        // Membuat logika agar layanan yang dipilih sebelumnya otomatis terseleksi
                        $selected = ($l['id_layanan'] == $data['id_layanan']) ? 'selected' : '';
                        echo "<option value='{$l['id_layanan']}' $selected>{$l['nama_layanan']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Deskripsi Proyek</label>
                <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
            </div>
            <div class="form-group">
                <label>Gambar Saat Ini</label>
                <br>
                <img src="../gambar/<?= $data['gambar']; ?>" width="150" style="border-radius: 8px; margin-bottom: 10px;">
                <label>Ganti Gambar (Kosongkan jika tidak ingin ganti)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <button type="submit" name="update" class="btn edit">Update Portofolio</button>
            <a href="?page=portofolio" class="btn hapus">Batal</a>
        </form>
    </div>
</div>