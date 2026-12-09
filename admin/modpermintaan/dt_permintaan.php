<?php
include '../config/database.php';

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($Connect, $_GET['keyword']) : '';
$sort = (isset($_GET['sort']) && $_GET['sort'] == 'ASC') ? 'ASC' : 'DESC';
$sql = "SELECT permintaan_jasa.*, layanan.nama_layanan FROM permintaan_jasa 
        LEFT JOIN layanan ON permintaan_jasa.id_layanan = layanan.id_layanan";

if (!empty($keyword)) {
    $sql .= " WHERE permintaan_jasa.kode_tiket LIKE '%$keyword%' OR permintaan_jasa.nama_pelanggan LIKE '%$keyword%'";
}

$sql .= " ORDER BY permintaan_jasa.id_permintaan $sort";
$query = mysqli_query($Connect, $sql);
$no = 1;
?>
<div class="content">
    <div class="admin-card-header">
        <h3>Kelola Permintaan Jasa</h3>
        <p>Daftar permintaan jasa yang masuk dari pengunjung website.</p>
        <a href="?page=tambahpermintaan" class="btn tambah">+ Tambah Permintaan</a>
    </div> 
    <div class="admin-table-container">
<form method="GET" action="" style="display: flex; gap: 10px; align-items: center; margin-bottom: 20px;">
    <input type="hidden" name="page" value="permintaan">
    <input type="text" name="keyword" placeholder="Cari Kode Tiket / Nama..." 
           value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>" 
           style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; width: 250px; font-size: 0.9rem;">
    <select name="sort" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: white; font-size: 0.9rem;">
        <option value="DESC" <?= (isset($_GET['sort']) && $_GET['sort'] == 'DESC') ? 'selected' : '' ?>>Terbaru</option>
        <option value="ASC" <?= (isset($_GET['sort']) && $_GET['sort'] == 'ASC') ? 'selected' : '' ?>>Terlama</option>
    </select>
    <button type="submit" style="padding: 8px 16px; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 500;">Cari / Filter</button>
    <a href="?page=permintaan" style="padding: 8px 16px; background: #64748b; color: white; text-decoration: none; border-radius: 6px; font-weight: 500; font-size: 0.9rem;">Reset</a>
</form>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Pelanggan</th>
                    <th style="white-space: nowrap;">Kode Tiket</th>
                    <th style="white-space: nowrap;">Status</th>
                    <th>Layanan</th>
                    <th>Alamat</th>
                    <th>No. WA</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php while ($data = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            
<td>
    <?php if (!empty($data['foto_referensi'])): ?>
        <div class="foto-preview-wrapper">
            <img src="../gambar/<?= htmlspecialchars($data['foto_referensi'], ENT_QUOTES, 'UTF-8');
             ?>"alt="Foto referensi"class="img-thumbnail-porto" >
          
    <button
    type="button"
    class="btn-lihat-foto"
    title="Lihat foto"
    aria-label="Lihat foto"
    onclick="lihatFoto('../gambar/<?= htmlspecialchars($data['foto_referensi'], ENT_QUOTES, 'UTF-8'); ?>')">
    <svg xmlns="http://www.w3.org/2000/svg"
         width="17" height="17"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round"
         aria-hidden="true">
        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>
</button>
        </div>
    <?php else: ?>
        <span style="color: #999; font-style: italic; font-size: 12px;">Tanpa foto</span>
    <?php endif; ?>
</td>
<td><strong style="color: #1e293b;"><?= htmlspecialchars($data['nama_pelanggan']); ?></strong></td>
    <td style="white-space: nowrap;">
        <span style="background-color:#1e293b; color:white; padding:4px 8px; border-radius:4px; font-family:monospace; font-size: 0.9rem;">
         <?= htmlspecialchars($data['kode_tiket'] ?? '-'); ?></span></td>
  <td>
    <?php 
    $status_val = !empty($data['status']) ? trim($data['status']) : 'Menunggu Konfirmasi';
     $st = strtolower($status_val);                            
    if ($st == 'selesai') {
    $bg_color = '#d1fae5'; $txt_color = '#047857';
    } elseif (strpos($st, 'proses ') !== false) {
     $bg_color = '#dbeafe'; $txt_color = '#1e40af';
     } elseif (strpos($st, 'survei') !== false) {
    $bg_color = '#ede9fe'; $txt_color = '#6d28d9';
     } elseif (strpos($st, 'batal') !== false) {
     $bg_color = '#fee2e2'; $txt_color = '#991b1b';
     } else {
     $bg_color = '#fef3c7'; $txt_color = '#b45309';} ?>
    <span style="background-color: <?= $bg_color; ?>; color: <?= $txt_color; ?>; padding: 4px 10px; border-radius: 20px; font-weight: bold; font-size: 0.8rem; display: inline-block;">
    <?= htmlspecialchars($status_val); ?></span>
    </td>
    <td style="color: #2563eb; font-weight: 500;"><?= htmlspecialchars($data['nama_layanan'] ?? 'Tidak pilih layanan'); ?></td>
    <td style="color: #64748b;"> <?= htmlspecialchars($data['alamat']); ?></td>
    <td style="color: #475569;"><?= htmlspecialchars($data['no_whatsapp']); ?></td>
                            
    <td style="white-space: nowrap;">
    <?php 
    $no_wa = $data['no_whatsapp'];
     if(substr($no_wa, 0, 1) == '0') {
     $no_wa = '62' . substr($no_wa, 1);}
     $tiket_wa = !empty($data['kode_tiket']) ? $data['kode_tiket'] : '(Belum Dibuat)';
     $pesan = "Halo Bapak/Ibu " . $data['nama_pelanggan'] . ", pembaruan status pesanan jasa Anda di Rezeki Berkah (Tiket: *" . $tiket_wa . "*): *" . $status_val . "*.";
    $link_wa = "https://wa.me/" . $no_wa . "?text=" . urlencode($pesan);
     ?>
    <div style="display: flex; gap: 4px; align-items: center;">
     <a href="<?= $link_wa ?>" target="_blank" class="btn" style="background-color: #25D366; color: white; text-decoration:none; padding: 6px 10px; font-size: 0.85rem; border-radius: 4px;">💬 WA</a>
     <a href="?page=ubahpermintaan&id=<?= $data['id_permintaan']; ?>" class="btn edit" style="padding: 6px 10px; font-size: 0.85rem;">Edit</a>

    <button
    type="button"
    class="btn hapus"
    style="padding: 6px 10px; font-size: 0.85rem;"
    onclick="konfirmasiHapusPermintaan(<?= (int) $data['id_permintaan']; ?>)">Hapus</button>
    </div>
        </td>
            </tr>
    <?php endwhile; ?>
    <?php else: ?>
    <tr>
        <td colspan="9" style="text-align: center; color: #94a3b8; padding: 25px; font-style: italic;">Belum ada data permintaan jasa.</td>
    </tr>
    <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div id="popupHapusPermintaan" class="konfirmasi-overlay">
    <div class="konfirmasi-box">
        <div class="konfirmasi-icon">!</div>
        <h3>Hapus permintaan?</h3>
        <p>
            Data permintaan jasa ini akan dihapus secara permanen.
            Yakin ingin melanjutkan?
        </p>
        <div class="konfirmasi-actions">
            <button type="button" class="btn-batal-popup" onclick="tutupKonfirmasiPermintaan()">Batal</button>
            <a id="tombolKonfirmasiHapusPermintaan" href="#"class="btn-hapus-popup"> Ya, hapus</a>
            </div>
        </div>
</div>
<div id="modalFotoPreview"
     class="modal-foto-preview"
     onclick="tutupFoto(event)">

    <div class="modal-foto-content">
        <button type="button"
                class="tutup-modal-foto"
                onclick="tutupFoto(event, true)"
                aria-label="Tutup">&times;</button>

        <img id="gambarPreviewBesar"
             src=""
             alt="Foto referensi ukuran besar">
    </div>
</div>


<script>
function lihatFoto(src) {
    document.getElementById('gambarPreviewBesar').src = src;
    document.getElementById('modalFotoPreview').classList.add('aktif');
}
function tutupFoto(event, paksaTutup = false) {
    if (paksaTutup || event.target.id === 'modalFotoPreview') {
        document.getElementById('modalFotoPreview').classList.remove('aktif');
        document.getElementById('gambarPreviewBesar').src = '';
    }
}
function konfirmasiHapusPermintaan(id) {
    const popup = document.getElementById('popupHapusPermintaan');
    const tombol = document.getElementById('tombolKonfirmasiHapusPermintaan');

    if (!popup || !tombol) return;

    tombol.href = '?page=hapuspermintaan&id=' + encodeURIComponent(id);
    popup.classList.add('aktif');
}
function tutupKonfirmasiPermintaan() {
    const popup = document.getElementById('popupHapusPermintaan');
    if (popup) popup.classList.remove('aktif');
}
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.getElementById('modalFotoPreview').classList.remove('aktif');
        document.getElementById('gambarPreviewBesar').src = '';
        tutupKonfirmasiPermintaan();
    }
});
document.getElementById('popupHapusPermintaan')
    .addEventListener('click', function(event) {
        if (event.target === this) {
            tutupKonfirmasiPermintaan();
        }
    });
function tampilkanToastPermintaan(pesan, berhasil = true) {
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
const daftarPesan = {
    tambah_sukses: ['Data berhasil disimpan', true],
    tambah_gagal: ['Data gagal disimpan', false],
    edit_sukses: ['Data berhasil diperbarui', true],
    hapus_sukses: ['Data berhasil dihapus', true],
    hapus_gagal: ['Data gagal dihapus', false]
};

if (kodePesan && daftarPesan[kodePesan]) {
    const [pesan, berhasil] = daftarPesan[kodePesan];
    tampilkanToastPermintaan(pesan, berhasil);
    const urlBersih = new URL(window.location.href);
    urlBersih.searchParams.delete('pesan');
    window.history.replaceState(
        {},
        document.title,
        urlBersih.pathname + urlBersih.search + urlBersih.hash
    );
}
</script>
