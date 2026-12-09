<?php
include '../config/database.php';

$id = (int) ($_GET['id'] ?? 0);
$query = mysqli_query($Connect, "SELECT * FROM layanan WHERE id_layanan = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data layanan tidak ditemukan.";
    exit;
}

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($Connect, $_POST['nama_layanan']);
    $deskripsi = mysqli_real_escape_string($Connect, $_POST['deskripsi']);
    $foto_baru = $_FILES['gambar']['name'] ?? '';
    $tmp_name  = $_FILES['gambar']['tmp_name'] ?? '';

    if (!empty($foto_baru)) {
        $ekstensi = strtolower(pathinfo($foto_baru, PATHINFO_EXTENSION));
        $nama_file_foto = time() . "_" . uniqid() . "." . $ekstensi;
        if (move_uploaded_file($tmp_name, "../gambar/" . $nama_file_foto)) {
            if (!empty($data['gambar']) && file_exists("../gambar/" . $data['gambar'])) {
                unlink("../gambar/" . $data['gambar']);
            }
            $update = mysqli_query(
                $Connect,
                "UPDATE layanan SET nama_layanan='$nama', deskripsi='$deskripsi', gambar='$nama_file_foto' WHERE id_layanan=$id"
            );
        } else {
            echo "<script>alert('Gagal mengunggah foto baru!');</script>";
            $update = false;
        }
    } else {
        $update = mysqli_query(
            $Connect,
            "UPDATE layanan SET nama_layanan='$nama', deskripsi='$deskripsi' WHERE id_layanan=$id"
        );
    }

    if ($update) {
        echo "<script>
            window.location.href = '?page=layanan&pesan=edit_sukses';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Gagal mengubah data!');
        </script>";
    }
}
?>

<div class="content">
    <div class="desc-content">
        <h3>Edit Data Layanan</h3>
        <br>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Layanan</label>
                <input type="text" name="nama_layanan" class="form-control" value="<?= htmlspecialchars($data['nama_layanan']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control" rows="5" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Foto Layanan Saat Ini</label><br>
                <?php if (!empty($data['gambar'])): ?>
                    <img src="../gambar/<?= htmlspecialchars($data['gambar']); ?>" width="100" style="border-radius: 4px; margin-bottom: 10px; object-fit: cover;"><br>
                <?php else: ?>
                    <p style="color: #888; font-size: 0.85rem; font-style: italic;">Tidak ada foto</p>
                <?php endif; ?>

                <label>Ganti Foto (Opsional / Kosongkan jika tidak ingin diubah)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>

            <button type="submit" name="update" class="btn edit">Update Data</button>
            <a href="?page=layanan" class="btn hapus">Batal</a>
        </form>
    </div>
</div>