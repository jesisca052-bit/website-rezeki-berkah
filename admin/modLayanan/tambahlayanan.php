<?php
include '../config/database.php';

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($Connect, $_POST['nama_layanan']);
    $deskripsi = mysqli_real_escape_string($Connect, $_POST['deskripsi']);
    $foto_name = $_FILES['gambar']['name'];
    $tmp_name  = $_FILES['gambar']['tmp_name'];
    $nama_file_foto = "";

    if (!empty($foto_name)) {
        $ekstensi = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION));
        $nama_file_foto = time() . "_" . uniqid() . "." . $ekstensi;
        move_uploaded_file($tmp_name, "../gambar/" . $nama_file_foto);
     }
    $insert = mysqli_query(
        $Connect,
        "INSERT INTO layanan (nama_layanan, deskripsi, gambar)
         VALUES ('$nama', '$deskripsi', '$nama_file_foto')"
    );
    
    if ($insert) {
        echo "<script>
            window.location.href = '?page=layanan&pesan=tambah_sukses';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Gagal menambahkan data!');
        </script>";
    }
}
?>
<div class="content">
    <div class="desc-content">
       <h3>Tambah Data Layanan</h3>
        <br>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Layanan</label>
                <input type="text" name="nama_layanan" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control" rows="5" required></textarea>
            </div>
            <div class="form-group">
                <label>Foto Layanan</label>
                <input type="file" name="gambar" class="form-control" accept="image/*" required>
            </div>
            <button type="submit" name="simpan" class="btn tambah">Simpan Data</button>
            <a href="?page=layanan" class="btn hapus">Batal</a>
        </form>
    </div>
</div>