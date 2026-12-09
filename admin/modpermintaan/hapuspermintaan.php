<?php
include '../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$query = mysqli_query(
    $Connect,
    "SELECT foto_referensi
     FROM permintaan_jasa
     WHERE id_permintaan = $id"
);
if ($id > 0 && $query && mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
    $hapus = mysqli_query(
        $Connect,
        "DELETE FROM permintaan_jasa
         WHERE id_permintaan = $id"
    );
    if ($hapus) {
        if (!empty($data['foto_referensi'])) {
            $pathFoto = "../gambar/" . $data['foto_referensi'];
            if (is_file($pathFoto)) {
                unlink($pathFoto);
            }
        }
        echo "<script>
            window.location.href = '?page=permintaan&pesan=hapus_sukses';
        </script>";
        exit;
    }
}
echo "<script>
    window.location.href = '?page=permintaan&pesan=hapus_gagal';
</script>";
exit;
?>