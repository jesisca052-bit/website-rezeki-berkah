
<?php
if (!isset($Connect)) {
    include __DIR__ . '/../../config/database.php';
}
$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    $hapus = mysqli_query(
        $Connect,
        "DELETE FROM testimoni WHERE id_testimoni = $id"
    );
    if ($hapus && mysqli_affected_rows($Connect) > 0) {
        header("Location: ?page=testimoni&pesan=hapus_sukses");
        exit;
    }
}
header("Location: ?page=testimoni&pesan=hapus_gagal");
exit;
