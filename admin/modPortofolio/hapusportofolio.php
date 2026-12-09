<?php
include '../config/database.php';
$id = $_GET['id'];
$query = mysqli_query($Connect, "SELECT gambar FROM portofolio WHERE id_portofolio = '$id'");
$data = mysqli_fetch_assoc($query);
if(file_exists("../gambar/".$data['gambar']) && $data['gambar'] != ""){
    unlink("../gambar/".$data['gambar']);
}
$hapus = mysqli_query($Connect, "DELETE FROM portofolio WHERE id_portofolio = '$id'");
if ($hapus) {
    echo "<script>
        window.location.href = '?page=portofolio&pesan=hapus_sukses';
    </script>";
} else {
    echo "<script>
        window.location.href = '?page=portofolio&pesan=hapus_gagal';
    </script>";
}
?>