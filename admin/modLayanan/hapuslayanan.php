<?php
include '../config/database.php';
$id = (int) ($_GET['id'] ?? 0);
$hapus = mysqli_query(
    $Connect,
    "DELETE FROM layanan WHERE id_layanan = $id"
);
if ($hapus) {
    header("Location: ?page=layanan&pesan=hapus_sukses");
} else {
    header("Location: ?page=layanan&pesan=hapus_gagal");
}
exit;
?>
