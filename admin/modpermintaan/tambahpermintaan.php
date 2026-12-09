<?php
include '../config/database.php';
if (isset($_POST['simpan'])) {
    $nama       = $_POST['nama_pelanggan'];
    $wa         = $_POST['no_whatsapp'];
    $id_layanan = $_POST['id_layanan'];
    $alamat     = $_POST['alamat'];
    $keterangan = $_POST['keterangan'];
    $foto_name = $_FILES['foto_referensi']['name'];
    $tmp_name  = $_FILES['foto_referensi']['tmp_name'];

    if (!empty($foto_name)) {
        move_uploaded_file($tmp_name, "../gambar/" . $foto_name);
    } else {
        $foto_name = "";
    }
    $insert = mysqli_query(
        $Connect,
        "INSERT INTO permintaan_jasa
        (nama_pelanggan, no_whatsapp, id_layanan, alamat, keterangan, foto_referensi)
        VALUES
        ('$nama', '$wa', '$id_layanan', '$alamat', '$keterangan', '$foto_name')"
    );
    if ($insert) {
        echo "<script>
            window.location.href = '?page=permintaan&pesan=tambah_sukses';
        </script>";
        exit;
    } else {
        echo "<script>
            window.location.href = '?page=permintaan&pesan=tambah_gagal';
        </script>";
        exit;
    }
}
?>
<div class="content">
    <div class="desc-content">
        <h3>Tambah Data Permintaan Jasa</h3>
        <br>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" required>
            </div>
            <div class="form-group">
                <label>No. WhatsApp</label>
                <input type="text" name="no_whatsapp" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Pilih Layanan</label>
                <select name="id_layanan" class="form-control" required>
                    <option value="">-- Pilih Layanan --</option>
                    <?php
                    $q_layanan = mysqli_query($Connect, "SELECT * FROM layanan");
                    while ($l = mysqli_fetch_assoc($q_layanan)) {
                        echo "<option value='{$l['id_layanan']}'>{$l['nama_layanan']}</option>";
                    }
                    ?>
                </select>
                </div>
            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control" required>
            </div>
                <div class="form-group">
                <label>Keterangan / Catatan</label>
                <textarea name="keterangan" class="form-control" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label>Foto Referensi (Opsional)</label>
                <input type="file" name="foto_referensi" class="form-control" accept="image/*">
                </div>
            <button type="submit" name="simpan" class="btn tambah">Simpan Data</button>
            <a href="?page=permintaan" class="btn hapus">Batal</a>
        </form>
    </div>
</div>