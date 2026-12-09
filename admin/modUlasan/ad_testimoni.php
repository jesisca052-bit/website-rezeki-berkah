<?php
if (!isset($Connect)) {
    include __DIR__ . "/../../config/database.php";
}
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    $queryHapus = "DELETE FROM testimoni WHERE id_testimoni = $id_hapus";
    
    if (mysqli_query($Connect, $queryHapus)) {
       echo "<script>alert('Ulasan berhasil dihapus!'); window.location.href='ad_index.php?page=testimoni';</script>";
    } else {
       echo "<script>alert('Gagal menghapus ulasan!');</script>";
    }
}
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($Connect, $_GET['keyword']) : '';
$sort = (isset($_GET['sort']) && $_GET['sort'] == 'ASC') ? 'ASC' : 'DESC';
$queryStr = "SELECT * FROM testimoni";

if (!empty($keyword)) {
    $queryStr .= " WHERE nama_klien LIKE '%$keyword%' OR komentar LIKE '%$keyword%' OR layanan LIKE '%$keyword%'";
}
$queryStr .= " ORDER BY id_testimoni $sort";
$result = mysqli_query($Connect, $queryStr);
?>

<div class="content">
        <div class="admin-card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3>Kelola Ulasan Pelanggan</h3>
            <p>Pantau testimoni yang masuk dari klien dan hapus ulasan yang tidak pantas.</p>
        </div>
        <div>
            <span style="color: #64748b; font-size: 0.9rem;">Home / <b>Ulasan</b></span>
        </div>
    </div>
    <form method="GET" action="ad_index.php" style="display: flex; gap: 10px; align-items: center; margin-bottom: 20px;">
        <input type="hidden" name="page" value="testimoni">
        
        <input type="text" name="keyword" placeholder="Cari Nama Klien / Komentar..." 
               value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>" 
               style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; width: 250px; font-size: 0.9rem;">

        <select name="sort" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: white; font-size: 0.9rem;">
            <option value="DESC" <?= (isset($_GET['sort']) && $_GET['sort'] == 'DESC') ? 'selected' : '' ?>>Terbaru</option>
            <option value="ASC" <?= (isset($_GET['sort']) && $_GET['sort'] == 'ASC') ? 'selected' : '' ?>>Terlama</option>
        </select>

        <button type="submit" style="padding: 8px 16px; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 500;">Cari / Filter</button>
        <a href="ad_index.php?page=testimoni" style="padding: 8px 16px; background: #64748b; color: white; text-decoration: none; border-radius: 6px; font-weight: 500; font-size: 0.9rem;">Reset</a>
    </form>
    <div class="admin-table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Klien</th>
                    <th>Layanan</th>
                    <th>Rating</th>
                    <th>Komentar / Ulasan</th>
                    <th>Tanggal</th>
                    <th style="text-align: center; width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td style='font-weight: 600; color: #1e293b;'>" . htmlspecialchars($row['nama_klien']) . "</td>";
                        echo "<td style='color: #2563eb; font-weight: 500;'>" . htmlspecialchars($row['layanan']) . "</td>";
                        echo "<td>
                                <span class='badge-rating'>
                                    ★ " . htmlspecialchars($row['rating']) . "
                                </span>
                              </td>";
                        echo "<td style='color: #334155; max-width: 250px;'>" . htmlspecialchars($row['komentar']) . "</td>";
                        echo "<td style='color: #64748b; font-size: 0.85rem; white-space: nowrap;'>" . date('d M Y, H:i', strtotime($row['tanggal'])) . "</td>";
                        echo "<td style='text-align: center;'>
    <button
        type='button'
        class='btn hapus'
        style='padding: 6px 12px; font-size: 0.82rem;'
        onclick='konfirmasiHapusUlasan(" . (int)$row['id_testimoni'] . ")'>
        Hapus
    </button>
</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='padding: 25px; text-align: center; color: #94a3b8; font-style: italic;'>Belum ada ulasan dari pelanggan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<div id="popupHapusUlasan" class="konfirmasi-overlay">
    <div class="konfirmasi-box">
        <div class="konfirmasi-icon">!</div>

        <h3>Hapus ulasan?</h3>

        <p>
            Ulasan pelanggan ini akan dihapus secara permanen.
            Yakin ingin melanjutkan?
        </p>

        <div class="konfirmasi-actions">
            <button
                type="button"
                class="btn-batal-popup"
                onclick="tutupKonfirmasiUlasan()">
                Batal
            </button>

            <a id="tombolKonfirmasiHapusUlasan"
               href="#"
               class="btn-hapus-popup">
                Ya, hapus
            </a>
        </div>
    </div>
</div>
<script>
function konfirmasiHapusUlasan(id) {
    const popup = document.getElementById('popupHapusUlasan');
    const tombol = document.getElementById('tombolKonfirmasiHapusUlasan');
    if (!popup || !tombol) return;

    tombol.href = '?page=hapusulasan&id=' + encodeURIComponent(id);
    popup.classList.add('aktif');

}

function tutupKonfirmasiUlasan() {
    document.getElementById('popupHapusUlasan')
        ?.classList.remove('aktif');
}


document.getElementById('popupHapusUlasan')
    .addEventListener('click', function(event) {
        if (event.target === this) {
            tutupKonfirmasiUlasan();
        }
    });

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        tutupKonfirmasiUlasan();
    }
});
function tampilkanToast(pesan, berhasil = true) {
    const toastLama = document.querySelector('.toast-notification');
    if (toastLama) toastLama.remove();

    const toast = document.createElement('div');
    toast.className = 'toast-notification' +
        (berhasil ? '' : ' toast-error');

    const ikon = document.createElement('span');
    ikon.className = 'toast-icon';
    ikon.textContent = berhasil ? '✓' : '!';

    const teks = document.createElement('span');
    teks.className = 'toast-message';
    teks.textContent = pesan;

    toast.append(ikon, teks);
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('toast-hilang');
        setTimeout(() => toast.remove(), 300);
    }, 2800);
}

const parameterPesan = new URLSearchParams(window.location.search);
const kodePesan = parameterPesan.get('pesan');

const daftarPesanUlasan = {
    hapus_sukses: ['Data berhasil dihapus', true],
    hapus_gagal: ['Data gagal dihapus', false]
};

if (kodePesan && daftarPesanUlasan[kodePesan]) {
    const [pesan, berhasil] = daftarPesanUlasan[kodePesan];
    tampilkanToast(pesan, berhasil);

    const urlBersih = new URL(window.location.href);
    urlBersih.searchParams.delete('pesan');

    window.history.replaceState(
        {},
        document.title,
        urlBersih.pathname + urlBersih.search + urlBersih.hash
    );
}
</script>
