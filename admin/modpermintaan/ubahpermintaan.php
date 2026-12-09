<?php
include '../config/database.php';
$id = $_GET['id'];
$query = mysqli_query($Connect, "SELECT * FROM permintaan_jasa WHERE id_permintaan = '$id'");
$data = mysqli_fetch_assoc($query);
if (isset($_POST['update'])) {
    $nama        = $_POST['nama_pelanggan'];
    $wa          = $_POST['no_whatsapp'];
    $id_layanan  = $_POST['id_layanan'];
    $alamat      = $_POST['alamat'];
    $keterangan  = $_POST['keterangan'];
    $kode_tiket  = $_POST['kode_tiket'];
    $status      = $_POST['status'];
    $foto_baru = $_FILES['foto_referensi']['name'];

    if (!empty($foto_baru)) {
        if (!empty($data['foto_referensi']) && file_exists("../gambar/" . $data['foto_referensi'])) {
            unlink("../gambar/" . $data['foto_referensi']);}
        $tmp_name = $_FILES['foto_referensi']['tmp_name'];
        move_uploaded_file($tmp_name, "../gambar/" . $foto_baru);
        $update = mysqli_query($Connect, "UPDATE permintaan_jasa SET 
                    nama_pelanggan='$nama', 
                    no_whatsapp='$wa', 
                    id_layanan='$id_layanan', 
                    alamat='$alamat', 
                    keterangan='$keterangan', 
                    kode_tiket='$kode_tiket',
                    status='$status',
                    foto_referensi='$foto_baru' 
                    WHERE id_permintaan='$id'");
    } else {
        $update = mysqli_query($Connect, "UPDATE permintaan_jasa SET 
                    nama_pelanggan='$nama', 
                    no_whatsapp='$wa', 
                    id_layanan='$id_layanan', 
                    alamat='$alamat', 
                    kode_tiket='$kode_tiket',
                    status='$status',
                    keterangan='$keterangan' 
                    WHERE id_permintaan='$id'");
    }
if ($update) {
    echo "<script>
        window.location.href = '?page=permintaan&pesan=edit_sukses';
    </script>";
    exit;
} else {
    echo "Gagal update: " . mysqli_error($Connect);
}
}
?>
<div class="content">
    <div class="desc-content">
        <h3>Edit Data Permintaan Jasa</h3>
        <br>
        <form action="" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label>Kode Tiket (Otomatis)</label>
        <?php
        $tiket_saat_ini = $data['kode_tiket'];
        if (empty($tiket_saat_ini)) {
            $tiket_saat_ini = "RZ-" . str_pad($id, 3, "0", STR_PAD_LEFT);
        }
        ?>
<input type="text" name="kode_tiket" class="form-control" value="<?= htmlspecialchars($tiket_saat_ini); ?>" readonly style="background-color: #e2e8f0; cursor: not-allowed; font-weight: bold; color: #475569;">
    <small style="color: #64748b; font-style: italic;">*Kode tiket dibuat otomatis dan tidak dapat diubah manual.</small>
</div>
 </div>
    <div class="form-group">
        <label>Status Proyek</label>
        <select name="status" class="form-control" required>
            <?php
            $opsi_status = ['Menunggu Konfirmasi', 'Survei Lokasi', 'Proses Pengerjaan', 'Selesai', 'Dibatalkan'];
            $status_saat_ini = !empty($data['status']) ? $data['status'] : 'Menunggu Konfirmasi';
            foreach ($opsi_status as $opsi) {
                $selected = ($status_saat_ini == $opsi) ? 'selected' : '';
                echo "<option value='$opsi' $selected>$opsi</option>";
            }
            ?>
        </select>
    </div>
    <div class="form-group">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" class="form-control" value="<?= htmlspecialchars($data['nama_pelanggan']); ?>" required>
    </div>
        <div class="form-group">
            <label>No. WhatsApp</label>
                <input type="text" name="no_whatsapp" class="form-control" value="<?= htmlspecialchars($data['no_whatsapp']); ?>" required>
            </div>
            <div class="form-group">
                <label>Pilih Layanan</label>
                <select name="id_layanan" class="form-control" required>
                    <?php
                    $q_layanan = mysqli_query($Connect, "SELECT * FROM layanan");
                    while ($l = mysqli_fetch_assoc($q_layanan)) {
                        $selected = ($l['id_layanan'] == $data['id_layanan']) ? 'selected' : '';
                        echo "<option value='{$l['id_layanan']}' $selected>{$l['nama_layanan']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($data['alamat']); ?>" required>
            </div>
            <div class="form-group">
                <label>Keterangan / Catatan</label>
                <textarea name="keterangan" class="form-control" rows="4" required><?= htmlspecialchars($data['keterangan']); ?></textarea>
            </div>
            <div class="form-group">
                <label>Foto Referensi Saat Ini</label><br>
                <?php if (!empty($data['foto_referensi'])): ?>
                    <img src="../gambar/<?= $data['foto_referensi']; ?>" width="120" style="border-radius: 5px; margin-bottom: 10px;"><br>
                <?php else: ?>
                    <p style="color: #888;">Tidak ada foto referensi</p>
                <?php endif; ?>
                <label>Ganti Foto (Kosongkan jika tidak ingin mengubah)</label>
                <input type="file" name="foto_referensi" class="form-control" accept="image/*">
            </div>
            <button type="submit" name="update" class="btn edit">Update Data</button>
            <a href="?page=permintaan" class="btn hapus">Batal</a>
        </form>
    </div>
</div>