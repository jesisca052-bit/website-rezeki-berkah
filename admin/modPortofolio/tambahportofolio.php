<?php
include '../config/database.php';

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($Connect, $_POST['judul_proyek']);
    $id_layanan = (int) $_POST['id_layanan'];
    $deskripsi = mysqli_real_escape_string($Connect, $_POST['deskripsi']);
    if (
        isset($_FILES['gambar']) &&
        $_FILES['gambar']['error'] === UPLOAD_ERR_OK
    ) {
        $nama_asli = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $ekstensi = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
        $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ekstensi, $ekstensi_diizinkan, true)) {
            echo "<script>alert('Format gambar harus JPG, JPEG, PNG, atau WEBP.');</script>";
        } else {
            $gambar = uniqid('porto_', true) . '.' . $ekstensi;
            $tujuan = '../gambar/' . $gambar;
            if (move_uploaded_file($tmp, $tujuan)) {
                $insert = mysqli_query(
                    $Connect,
                    "INSERT INTO portofolio
                    (id_layanan, judul_proyek, deskripsi, gambar)
                    VALUES
                    ($id_layanan, '$judul', '$deskripsi', '$gambar')"
                );
                if ($insert) {
                    echo "<script>
                        window.location.href = '?page=portofolio&pesan=tambah_sukses';
                    </script>";
                    exit;
                } else {
                    if (is_file($tujuan)) {
                        unlink($tujuan);
                    }
                    echo "<script>alert('Gagal menyimpan portofolio ke database.');</script>";
                }
            } else {
                echo "<script>alert('Gagal mengupload gambar.');</script>";
            }
        }
    } else {
        echo "<script>alert('Pilih gambar proyek terlebih dahulu.');</script>";
    }
}
?>

<div class="content">
    <div class="desc-content">
        <h3>Tambah Dokumentasi Portofolio</h3>
        <br>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul Proyek</label>
                <input type="text" name="judul_proyek" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Kategori Layanan</label>
                <select name="id_layanan" class="form-control" required>
                    <option value="">-- Pilih Layanan --</option>
                    <?php 
                    $q_layanan = mysqli_query($Connect, "SELECT * FROM layanan");
                    while($l = mysqli_fetch_assoc($q_layanan)){
                        echo "<option value='{$l['id_layanan']}'>{$l['nama_layanan']}</option>";
                    }
                    ?>
                </select>
                </div>
            <div class="form-group">
                <label>Deskripsi Proyek</label>
                <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label>Upload Gambar Proyek</label>
                <input type="file" name="gambar" class="form-control" accept="image/*" required>
            </div>
            <button type="submit" name="simpan" class="btn tambah">Simpan Portofolio</button>
            <a href="?page=portofolio" class="btn hapus">Batal</a>
            </form>
    </div>
</div>