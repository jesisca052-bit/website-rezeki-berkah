<?php
include '../config/database.php';
$query = mysqli_query($Connect, "SELECT portofolio.*, layanan.nama_layanan
                                 FROM portofolio
                                 LEFT JOIN layanan
                                 ON portofolio.id_layanan = layanan.id_layanan
                                 ORDER BY portofolio.id_portofolio DESC");

$no = 1;
?>
<div class="content">
    <div class="admin-card-header">
        <h3>Manajemen Data Portofolio</h3>
        <p>Kelola dokumentasi hasil pengerjaan proyek di sini.</p>
        <a href="?page=tambahportofolio" class="btn tambah">
            + Tambah Portofolio
        </a>
    </div>
    <div class="admin-table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul Proyek</th>
                    <th>Kategori Layanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($query && mysqli_num_rows($query) > 0) { ?>
                    <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <?php if (!empty($data['gambar'])): ?>
                                <div class="foto-preview-wrapper">
                                    <img src="../gambar/<?= htmlspecialchars($data['gambar'], ENT_QUOTES, 'UTF-8'); ?>"
                                        alt="Foto Portofolio"
                                         class="img-thumbnail-porto">
                                        <button type="button"
                                                class="btn-lihat-foto"
                                                title="Lihat foto"
                                                aria-label="Lihat foto"
                                                onclick="lihatFoto('../gambar/<?= htmlspecialchars($data['gambar'], ENT_QUOTES, 'UTF-8'); ?>')">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #999; font-style: italic; font-size: 12px;">Tanpa foto</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight: 600; color: #1e293b;">
                                <?= htmlspecialchars($data['judul_proyek']); ?>
                            </td>
                            <td style="color: #2563eb; font-weight: 500;">
                                <?= htmlspecialchars($data['nama_layanan'] ?? 'Tidak ada kategori'); ?>
                            </td>
                            <td>
                                <a href="?page=ubahportofolio&id=<?= (int) $data['id_portofolio']; ?>" class="btn edit">Edit</a>
                                <button
                                    type="button"
                                    class="btn hapus"
                                    onclick="konfirmasiHapusPortofolio(<?= (int) $data['id_portofolio']; ?>)"
                                >Hapus</button>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: #94a3b8;">
                            Belum ada data portofolio.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalFotoPreview" class="modal-foto-preview" onclick="tutupFoto(event)">
    <div class="modal-foto-content">
        <button type="button" class="tutup-modal-foto" onclick="tutupFoto(event, true)" aria-label="Tutup">&times;</button>
        <img id="gambarPreviewBesar" src="" alt="Foto preview besar">
    </div>
</div>

<div id="popupHapusPortofolio" class="konfirmasi-overlay">
    <div class="konfirmasi-box">
        <div class="konfirmasi-icon">!</div>
        <h3>Hapus portofolio?</h3>
        <p>
            Data portofolio ini akan dihapus.
            Yakin ingin melanjutkan?
        </p>
        <div class="konfirmasi-actions">
            <button
                type="button"
                class="btn-batal-popup"
                onclick="tutupKonfirmasiPortofolio()">Batal
            </button>

            <a
                id="tombolKonfirmasiHapusPortofolio"
                href="#"
                class="btn-hapus-popup"
            >Ya, hapus</a>
        </div>
    </div>
</div>

<script>
function lihatFoto(src) {
    const modal = document.getElementById('modalFotoPreview');
    const img = document.getElementById('gambarPreviewBesar');
    if (!modal || !img) return;
    img.src = src;
    modal.classList.add('aktif');
}

function tutupFoto(event, paksaTutup = false) {
    const modal = document.getElementById('modalFotoPreview');
    const img = document.getElementById('gambarPreviewBesar');
    if (!modal || !img) return;
    if (paksaTutup || event.target.id === 'modalFotoPreview') {
        modal.classList.remove('aktif');
        img.src = '';
    }
}

function konfirmasiHapusPortofolio(id) {
    const popup = document.getElementById('popupHapusPortofolio');
    const tombolHapus = document.getElementById('tombolKonfirmasiHapusPortofolio');
    if (!popup || !tombolHapus) return;
    tombolHapus.href = '?page=hapusportofolio&id=' + encodeURIComponent(id);
    popup.classList.add('aktif');
}

function tutupKonfirmasiPortofolio() {
    const popup = document.getElementById('popupHapusPortofolio');

    if (popup) {
        popup.classList.remove('aktif');
    }
}

document.getElementById('popupHapusPortofolio').addEventListener('click', function(event) {
    if (event.target === this) {
        tutupKonfirmasiPortofolio();
    }
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modal = document.getElementById('modalFotoPreview');
        const img = document.getElementById('gambarPreviewBesar');
        if (modal) modal.classList.remove('aktif');
        if (img) img.src = '';
        tutupKonfirmasiPortofolio();
    }
});

function tampilkanToastPortofolio(pesan, berhasil) {
    const toastLama = document.querySelector('.toast-notification');
    if (toastLama) toastLama.remove();

    const toast = document.createElement('div');
    toast.className = 'toast-notification' + (berhasil ? '' : ' toast-error');

    const ikon = document.createElement('span');
    ikon.className = 'toast-icon';
    ikon.textContent = berhasil ? '✓' : '!';

    const teks = document.createElement('span');
    teks.className = 'toast-message';
    teks.textContent = pesan;

    toast.appendChild(ikon);
    toast.appendChild(teks);
    document.body.appendChild(toast);

    setTimeout(function() {
        toast.classList.add('toast-hilang');
        setTimeout(function() {
            toast.remove();
        }, 300);
    }, 3000);
}

const parameterPesanPortofolio = new URLSearchParams(window.location.search);
const kodePesanPortofolio = parameterPesanPortofolio.get('pesan');
const daftarPesanPortofolio = {
    tambah_sukses: ['Data berhasil disimpan', true],
    edit_sukses: ['Data berhasil diperbarui', true],
    hapus_sukses: ['Data berhasil dihapus', true],
    hapus_gagal: ['Data gagal dihapus', false]
};

if (kodePesanPortofolio && daftarPesanPortofolio[kodePesanPortofolio]) {
    const [pesan, berhasil] = daftarPesanPortofolio[kodePesanPortofolio];
    tampilkanToastPortofolio(pesan, berhasil);
    const urlBersih = new URL(window.location.href);
    urlBersih.searchParams.delete('pesan');

    window.history.replaceState(
        {},
        document.title,
        urlBersih.pathname + urlBersih.search + urlBersih.hash
    );
}
</script>