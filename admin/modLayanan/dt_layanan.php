<?php
include '../config/database.php';

$query = mysqli_query($Connect, "SELECT * FROM layanan ORDER BY id_layanan DESC");
$no = 1;
?>
<div class="content">
    <div class="admin-card-header">
        <h3>Manajemen Data Layanan</h3>
        <p>Pada halaman ini menampilkan daftar layanan Rezeki Berkah Utama Group</p>
        <a href="?page=tambahlayanan" class="btn tambah">+ Tambah Layanan</a>
    </div>

    <div class="admin-table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Layanan</th>
                    <th>Deskripsi Singkat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <?php if (!empty($data['gambar'])): ?>
                            <div class="foto-preview-wrapper">
                                <img src="../gambar/<?= htmlspecialchars($data['gambar'], ENT_QUOTES, 'UTF-8'); ?>" alt="Foto Layanan" class="img-thumbnail-porto" style="width: 45px; height: 45px; object-fit: cover; border-radius: 4px;">
                                <button type="button" class="btn-lihat-foto" title="Lihat foto" onclick="lihatFoto('../gambar/<?= htmlspecialchars($data['gambar'], ENT_QUOTES, 'UTF-8'); ?>')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        <?php else: ?>
                            <span style="color: #999; font-style: italic; font-size: 12px;">Tanpa foto</span>
                        <?php endif; ?>
                    </td>

                    <td style="font-weight: 600; color: #1e293b;">
                        <?= htmlspecialchars($data['nama_layanan']); ?>
                    </td>

                    <td style="color: #64748b;">
                        <?= htmlspecialchars(substr($data['deskripsi'], 0, 70)); ?>...
                    </td>

                    <td>
                        <a href="?page=editlayanan&id=<?= (int) $data['id_layanan']; ?>"
                            class="btn edit">Edit</a>
                        <button
                            type="button"
                            class="btn hapus"
                            onclick="konfirmasiHapusLayanan(<?= (int) $data['id_layanan']; ?>)">
                            Hapus
                        </button>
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

<div id="popupHapusLayanan" class="konfirmasi-overlay">
    <div class="konfirmasi-box">
        <div class="konfirmasi-icon">!</div>
        <h3>Hapus layanan?</h3>

        <p>
            Data layanan ini akan dihapus secara permanen.
            Yakin ingin melanjutkan?
        </p>

        <div class="konfirmasi-actions">
            <button
                type="button"
                class="btn-batal-popup"
                onclick="tutupKonfirmasiLayanan()">
                Batal
            </button>

            <a id="tombolKonfirmasiHapus"
               href="#"
               class="btn-hapus-popup">
                Ya, hapus
            </a>
        </div>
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

const daftarPesan = {
    tambah_sukses: ['Data berhasil disimpan', true],
    edit_sukses: ['Data berhasil diperbarui', true],
    hapus_sukses: ['Data berhasil dihapus', true],
    hapus_gagal: ['Data gagal dihapus', false]
};

if (kodePesan && daftarPesan[kodePesan]) {
    const [pesan, berhasil] = daftarPesan[kodePesan];
    tampilkanToast(pesan, berhasil);
    const urlBersih = new URL(window.location.href);
    urlBersih.searchParams.delete('pesan');

    window.history.replaceState(
        {},
        document.title,
        urlBersih.pathname + urlBersih.search + urlBersih.hash
    );
}

function konfirmasiHapusLayanan(id) {
    const popup = document.getElementById('popupHapusLayanan');
    const tombolHapus = document.getElementById('tombolKonfirmasiHapus');

    if (!popup || !tombolHapus) return;

    tombolHapus.href = '?page=hapuslayanan&id=' + encodeURIComponent(id);
    popup.classList.add('aktif');
}

function tutupKonfirmasiLayanan() {
    const popup = document.getElementById('popupHapusLayanan');

    if (popup) {
        popup.classList.remove('aktif');
    }
}
document.getElementById('popupHapusLayanan')
    .addEventListener('click', function(event) {
        if (event.target === this) {
            tutupKonfirmasiLayanan();
        }
    });

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        tutupKonfirmasiLayanan();
        document.getElementById('modalFotoPreview').classList.remove('aktif');
        document.getElementById('gambarPreviewBesar').src = '';
    }
});
</script>