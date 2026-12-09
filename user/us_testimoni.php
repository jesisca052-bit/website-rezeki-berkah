<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($Connect)) {
    include __DIR__ . "/../config/database.php";
}

$session_id = $_SESSION['my_latest_review_id'] ?? 0;
$aksi = $_GET['aksi'] ?? '';
$id_param = (int)($_GET['id'] ?? 0);

if ($aksi === 'hapus_ulasan' && $id_param === $session_id && $session_id > 0) {
    $hapus = mysqli_query($Connect, "DELETE FROM testimoni WHERE id_testimoni = $id_param");
    
    if ($hapus) {
        unset($_SESSION['my_latest_review_id']);
        $_SESSION['popupUlasan'] = 'success';
        $_SESSION['pesanUlasan'] = 'Ulasan Anda berhasil dihapus dari sistem.';
    } else {
        $_SESSION['popupUlasan'] = 'error';
        $_SESSION['pesanUlasan'] = 'Gagal menghapus ulasan. Silakan coba lagi.';
    }

    header('Location: index.php?page=home#ulasan', true, 303);
    exit;
}

if (isset($_POST['update_ulasan'])) {
    $id_edit = (int)($_POST['id_testimoni'] ?? 0);
    if ($id_edit === $session_id && $session_id > 0) {
        $nama = trim($_POST['nama_klien'] ?? '');
        $layanan = trim($_POST['layanan'] ?? '');
        $rating = (int) ($_POST['rating'] ?? 0);
        $komentar = trim($_POST['komentar'] ?? '');

        if ($nama !== '' && $layanan !== '' && $komentar !== '' && $rating >= 1 && $rating <= 5) {
            $stmt = mysqli_prepare($Connect, "UPDATE testimoni SET nama_klien=?, layanan=?, rating=?, komentar=? WHERE id_testimoni=?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssisi", $nama, $layanan, $rating, $komentar, $id_edit);
                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['popupUlasan'] = 'success';
                    $_SESSION['pesanUlasan'] = 'Ulasan Anda berhasil diperbarui!';
                } else {
                    $_SESSION['popupUlasan'] = 'error';
                    $_SESSION['pesanUlasan'] = 'Gagal memperbarui ulasan.';
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            $_SESSION['popupUlasan'] = 'error';
            $_SESSION['pesanUlasan'] = 'Mohon lengkapi semua data edit dengan benar.';
        }
    }
    header('Location: index.php?page=home#ulasan', true, 303);
    exit;
}

$popupUlasan = $_SESSION['popupUlasan'] ?? '';
$pesanUlasan = $_SESSION['pesanUlasan'] ?? '';

unset($_SESSION['popupUlasan'], $_SESSION['pesanUlasan']);

if (isset($_POST['kirim_ulasan'])) {
    $nama = trim($_POST['nama_klien'] ?? '');
    $layanan = trim($_POST['layanan'] ?? '');
    $rating = (int) ($_POST['rating'] ?? 0);
    $komentar = trim($_POST['komentar'] ?? '');

    $popupUlasan = 'error';
    $pesanUlasan = 'Mohon lengkapi semua data ulasan dengan benar.';

    if (
        $nama !== '' &&
        $layanan !== '' &&
        $komentar !== '' &&
        $rating >= 1 &&
        $rating <= 5
    ) {
        $stmt = mysqli_prepare(
            $Connect,
            "INSERT INTO testimoni
             (nama_klien, layanan, rating, komentar)
             VALUES (?, ?, ?, ?)"
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "ssis",
                $nama,
                $layanan,
                $rating,
                $komentar
            );
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['my_latest_review_id'] = mysqli_insert_id($Connect);
                $popupUlasan = 'success';
                $pesanUlasan = 'Terima kasih sudah berbagi pengalaman bersama kami!';
            } else {
                $pesanUlasan = 'Ulasan belum berhasil disimpan. Silakan coba lagi.';
            }

            mysqli_stmt_close($stmt);
        } else {
            $pesanUlasan = 'Terjadi kesalahan saat memproses ulasan.';
        }
    }

    $_SESSION['popupUlasan'] = $popupUlasan;
    $_SESSION['pesanUlasan'] = $pesanUlasan;

    header('Location: index.php?page=home#ulasan', true, 303);
    exit;
}

$dataEdit = null;
if ($aksi === 'edit_ulasan' && $id_param === $session_id && $session_id > 0) {
    $qEdit = mysqli_query($Connect, "SELECT * FROM testimoni WHERE id_testimoni = $id_param");
    if (mysqli_num_rows($qEdit) > 0) {
        $dataEdit = mysqli_fetch_assoc($qEdit);
    }
}
$queryTestimoni = "SELECT * FROM testimoni
                   ORDER BY id_testimoni DESC LIMIT 6";
$resultTestimoni = mysqli_query($Connect, $queryTestimoni);
?>

<section id="ulasan" class="scroll-animate" style="background-color: #ffffff; padding: 80px 10%; border-top: 1px solid #e2e8f0;">
    <div style="text-align: center; margin-bottom: 50px;">
        <p class="section-subtitle">APA KATA MEREKA</p>
        <h2 style="font-size: 2.2rem; color: #1e293b; margin-top: 10px;">Testimoni Pelanggan</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
        <?php if (mysqli_num_rows($resultTestimoni) > 0) : ?>
            <?php while ($row = mysqli_fetch_assoc($resultTestimoni)) : ?>
                <div class="portal-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="color: #f59e0b; margin-bottom: 15px; font-size: 1.2rem;">
                            <?= str_repeat('★', (int)$row['rating']) . str_repeat('☆', 5 - (int)$row['rating']); ?>
                        </div>
                        <p style="color: #475569; font-style: italic; line-height: 1.6; margin-bottom: 20px;">"<?= htmlspecialchars($row['komentar']); ?>"</p>
                        <h4 style="color: #1e293b; margin: 0;"><?= htmlspecialchars($row['nama_klien']); ?></h4>
                        <span style="color: #94a3b8; font-size: 0.9rem;"><?= htmlspecialchars($row['layanan']); ?></span>
                    </div>

                    <?php if (isset($_SESSION['my_latest_review_id']) && $_SESSION['my_latest_review_id'] == $row['id_testimoni']) : ?>
                        <div style="border-top: 1px dashed #cbd5e1; margin-top: 15px; padding-top: 12px; display: flex; gap: 8px;">
                            <a href="index.php?page=home&aksi=edit_ulasan&id=<?= $row['id_testimoni']; ?>#ulasan" style="background: #f59e0b; color: white; padding: 5px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem; font-weight: bold;">Edit</a>
                            <button type="button" onclick="konfirmasiHapusUlasan(<?= (int)$row['id_testimoni']; ?>)" style="background: #dc2626; color: white; padding: 5px 12px; border-radius: 4px; border: none; font-size: 0.8rem; font-weight: bold; cursor: pointer;">Hapus</button>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <p style="text-align: center; color: #94a3b8; width: 100%;">Belum ada ulasan saat ini. Jadilah yang pertama memberikan ulasan!</p>
        <?php endif; ?>
    </div>

    <div style="margin-top: 60px; display: flex; justify-content: center;">
        <div class="portal-card" style="width: 100%; max-width: 600px;">
            <h3 style="text-align: center; color: #1e293b; margin-top: 0; margin-bottom: 25px; font-size: 1.5rem;">
                <?= $dataEdit ? 'Edit Ulasan Anda' : 'Tulis Ulasan Anda'; ?>
            </h3>
            
            <form action="" method="POST">
                <?php if ($dataEdit): ?>
                    <input type="hidden" name="id_testimoni" value="<?= $dataEdit['id_testimoni']; ?>">
                <?php endif; ?>

                <div style="margin-bottom: 15px;">
                    <input type="text" name="nama_klien" placeholder="Masukkan Nama Anda" value="<?= htmlspecialchars($dataEdit['nama_klien'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-family: inherit;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <select name="layanan" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-family: inherit; color: #475569;">
                        <option value="">-- Pilih Layanan yang Diulas --</option>
                        <?php 
                        $opsi_layanan = [
                            "Pembangunan Rumah", 
                            "Renovasi Bangunan", 
                            "Konstruksi Baja Berat/Ringan", 
                            "Bengkel Las & Pagar", 
                            "Pemasangan Plafon PVC"
                        ];
                        $val_layanan = $dataEdit['layanan'] ?? '';
                        foreach ($opsi_layanan as $opt) {
                            $selected = ($val_layanan === $opt) ? 'selected' : '';
                            echo "<option value=\"$opt\" $selected>$opt</option>";
                        }
                        ?>
                    </select>
                </div>

                <div style="margin-bottom: 15px; text-align: center;">
                    <label style="display: block; margin-bottom: 10px; color: #475569; font-weight: bold;">Beri Rating Bintang:</label>
                    <div id="starRating" style="display: flex; flex-direction: row-reverse; justify-content: center; gap: 5px; font-size: 2rem; color: #cbd5e1; cursor: pointer;">
                        <style>
                            #starRating input { display: none; }
                            #starRating label { cursor: pointer; transition: color 0.2s; }
                            #starRating input:checked ~ label,
                            #starRating label:hover,
                            #starRating label:hover ~ label { color: #f59e0b; }
                        </style>
                        <?php $rEdit = (int)($dataEdit['rating'] ?? 0); ?>
                        <input type="radio" id="star5" name="rating" value="5" <?= $rEdit === 5 ? 'checked' : ''; ?> required><label for="star5">★</label>
                        <input type="radio" id="star4" name="rating" value="4" <?= $rEdit === 4 ? 'checked' : ''; ?>><label for="star4">★</label>
                        <input type="radio" id="star3" name="rating" value="3" <?= $rEdit === 3 ? 'checked' : ''; ?>><label for="star3">★</label>
                        <input type="radio" id="star2" name="rating" value="2" <?= $rEdit === 2 ? 'checked' : ''; ?>><label for="star2">★</label>
                        <input type="radio" id="star1" name="rating" value="1" <?= $rEdit === 1 ? 'checked' : ''; ?>><label for="star1">★</label>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <textarea name="komentar" rows="4" placeholder="Ceritakan pengalaman Anda bersama tim kami..." required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-family: inherit; resize: vertical;"><?= htmlspecialchars($dataEdit['komentar'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                
                <?php if ($dataEdit): ?>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="update_ulasan" class="btn-utama" style="flex: 1; padding: 15px; border-radius: 8px; border: none; cursor: pointer; font-size: 1.1rem;">Simpan Perubahan</button>
                        <a href="index.php?page=home#ulasan" style="flex: 1; background: #e2e8f0; color: #475569; padding: 15px; border-radius: 8px; border: none; font-size: 1.1rem; text-decoration: none; text-align: center; font-weight: bold; line-height: 1.2;">Batal</a>
                    </div>
                <?php else: ?>
                    <button type="submit" name="kirim_ulasan" class="btn-utama" style="width: 100%; padding: 15px; border-radius: 8px; border: none; cursor: pointer; font-size: 1.1rem;">Kirim Ulasan</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>

<?php if ($popupUlasan !== ''): ?>
<div class="popup-overlay" id="popupUlasan">
    <div class="popup-box" role="dialog" aria-modal="true" aria-labelledby="judulPopupUlasan">
        <div class="popup-icon <?= $popupUlasan === 'success' ? 'sukses' : 'gagal' ?>">
            <?= $popupUlasan === 'success' ? '✓' : '!' ?>
        </div>

        <h2 id="judulPopupUlasan">
            <?= $popupUlasan === 'success' ? 'Berhasil!' : 'Belum Berhasil' ?>
        </h2>

        <p><?= htmlspecialchars($pesanUlasan, ENT_QUOTES, 'UTF-8') ?></p>

        <button type="button" class="popup-button" onclick="tutupPopupUlasan()">Mengerti</button>
    </div>
</div>
<?php endif; ?>

<div id="popupKonfirmasiHapus" class="konfirmasi-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 9999;">
    <div class="konfirmasi-box" style="background: white; padding: 30px; border-radius: 12px; width: 100%; max-width: 400px; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
        <div class="konfirmasi-icon" style="width: 50px; height: 50px; background: #fee2e2; color: #dc2626; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 15px auto;">!</div>
        <h3 style="margin-bottom: 10px; color: #1e293b;">Yakin ingin menghapus ulasan?</h3>
        <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 25px;">Ulasan Anda akan dihapus secara permanen dari sistem.</p>
        <div class="konfirmasi-actions" style="display: flex; gap: 10px;">
            <button type="button" onclick="tutupKonfirmasiHapus()" class="btn-batal-popup" style="flex: 1; background: #e2e8f0; color: #475569; padding: 10px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">Batal</button>
            <a id="linkEksekusiHapus" href="#" class="btn-hapus-popup" style="flex: 1; background: #dc2626; color: white; padding: 10px; border-radius: 6px; text-decoration: none; font-weight: bold; display: flex; align-items: center; justify-content: center;">Ya, Hapus</a>
        </div>
    </div>
</div>

<script>
function tutupPopupUlasan() {
    const popup = document.getElementById('popupUlasan');
    if (popup) { popup.remove(); }
}

function konfirmasiHapusUlasan(id) {
    const modalHapus = document.getElementById('popupKonfirmasiHapus');
    const tombolHapus = document.getElementById('linkEksekusiHapus');
    
    if (modalHapus && tombolHapus) {
        tombolHapus.href = 'index.php?page=home&aksi=hapus_ulasan&id=' + id + '#ulasan';
        modalHapus.style.display = 'flex';
    }
}
function tutupKonfirmasiHapus() {
    const modalHapus = document.getElementById('popupKonfirmasiHapus');
    if (modalHapus) {
        modalHapus.style.display = 'none';
    }
}
</script>