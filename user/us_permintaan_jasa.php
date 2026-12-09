<?php
if (!isset($Connect)) {
    include __DIR__ . "/../config/database.php";
}

$pesan = "";

$nama_pelanggan = '';
$no_whatsapp = '';
$alamat = '';
$keterangan = '';

$id_layanan_terpilih = $_GET['id'] ?? '';

if (isset($_POST['kirim_permintaan'])) {
    $pesan = "";
    $nama_pelanggan = $_POST['nama_pelanggan'] ?? '';
    $no_whatsapp    = $_POST['no_whatsapp'] ?? '';
    $id_layanan     = $_POST['id_layanan'] ?? '';
    $alamat         = $_POST['alamat'] ?? '';
    $keterangan     = $_POST['keterangan'] ?? '';

    $id_layanan_terpilih = $_POST['id_layanan'] ?? $_GET['id'] ?? '';
    
    if (!preg_match("/^[a-zA-Z\s]+$/", $nama_pelanggan)) {
        $pesan = "<div class='alert-gagal'>Nama lengkap hanya boleh berisi huruf dan spasi!</div>";
    }
    elseif (!preg_match("/^[0-9]{10,15}$/", $no_whatsapp)) {
        $pesan = "<div class='alert-gagal'>Nomor WhatsApp tidak valid! Gunakan format angka 10-15 digit (contoh: 08123456789).</div>";
    }
    elseif (empty(trim($alamat)) || strlen(trim($alamat)) < 10) {
    $pesan = "<div class='alert-gagal'>Alamat wajib diisi minimal 10 karakter!</div>";
    }
    else {
        $nama_pelanggan = mysqli_real_escape_string($Connect, $nama_pelanggan);
        $no_whatsapp    = mysqli_real_escape_string($Connect, $no_whatsapp);
        $id_layanan     = mysqli_real_escape_string($Connect, $id_layanan);
        $alamat         = mysqli_real_escape_string($Connect, $alamat);
        $keterangan     = mysqli_real_escape_string($Connect, $keterangan);
        $foto_referensi = "";
        $upload_ok = true;

        if (isset($_FILES['foto_referensi']['name']) && $_FILES['foto_referensi']['name'] != "") {
            $nama_file_asli = $_FILES['foto_referensi']['name'];
            $ukuran_file    = $_FILES['foto_referensi']['size'];
            $ekstensi       = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));
            $ekstensi_diperbolehkan = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ekstensi, $ekstensi_diperbolehkan)) {
                $upload_ok = false;
                $pesan = "<div class='alert-gagal'>Format foto tidak valid! Hanya diperbolehkan JPG, JPEG, PNG, dan WEBP.</div>";
            }
            elseif ($ukuran_file > 2097152) {
                $upload_ok = false;
                $pesan = "<div class='alert-gagal'>Ukuran foto terlalu besar! Maksimal 2 MB.</div>";
            } else {
                $nama_file = time() . "_" . uniqid() . "." . $ekstensi;
                $target_path = __DIR__ . "/../gambar/" . $nama_file;

                if (move_uploaded_file($_FILES['foto_referensi']['tmp_name'], $target_path)) {
                    $foto_referensi = $nama_file;
                } else {
                    $upload_ok = false;
                    $pesan = "<div class='alert-gagal'>Gagal mengunggah gambar ke server!</div>";
                }
            }
        }
    
        if ($upload_ok) {
            $q_cek = mysqli_query($Connect, "SELECT MAX(id_permintaan) as max_id FROM permintaan_jasa");
            $d_cek = mysqli_fetch_assoc($q_cek);
            $next_id = ($d_cek['max_id'] ?? 0) + 1;
            $kode_tiket = "RZ-" . str_pad($next_id, 3, "0", STR_PAD_LEFT);

            $query_simpan = "INSERT INTO permintaan_jasa 
                (nama_pelanggan, no_whatsapp, id_layanan, alamat, keterangan, foto_referensi, status, kode_tiket) 
                VALUES ('$nama_pelanggan', '$no_whatsapp', '$id_layanan', '$alamat', '$keterangan', '$foto_referensi', 'Menunggu Konfirmasi', '$kode_tiket')";

            if (mysqli_query($Connect, $query_simpan)) {
                
                $q_lay = mysqli_query($Connect, "SELECT nama_layanan FROM layanan WHERE id_layanan = '$id_layanan'");
                $d_lay = mysqli_fetch_assoc($q_lay);
                $nama_layanan_teks = $d_lay['nama_layanan'] ?? 'Layanan Umum';

                $nomor_admin_wa = "6282280441022";

                $pesan_wa = "Halo Admin Rezeki Berkah Utama Group, saya ingin memesan layanan jasa.%0a%0a" .
                            "*Kode Tiket:* $kode_tiket%0a" .
                            "*Nama Klien:* $nama_pelanggan%0a" .
                            "*Pilihan Layanan:* $nama_layanan_teks%0a" .
                            "*No. WhatsApp Klien:* $no_whatsapp%0a" .
                            "*Alamat:* $alamat%0a" .
                            "*Keterangan:* $keterangan";
                
                $link_whatsapp = "https://api.whatsapp.com/send?phone=" . $nomor_admin_wa . "&text=" . $pesan_wa;

                $pesan = "
                <div class='alert-sukses' style='text-align: center; padding: 20px;'>
                    <h3 style='margin-bottom: 10px; color: #047857;'>🎉 Pengajuan Berhasil Dikirim!</h3>
                    <p style='margin-bottom: 15px;'>Kode Tiket Anda: <b>$kode_tiket</b>. Data telah tersimpan di sistem.</p>
                    <p style='margin-bottom: 20px; font-size: 0.9rem; color: #475569;'>Silakan klik tombol di bawah untuk 
                    mengirim konfirmasi pesanan secara instan ke WhatsApp Admin:</p>
                    <a href='$link_whatsapp' target='_blank' style='background-color: #25D366; color: white; padding: 12px 24px;
                    border-radius: 8px;text-decoration: none; font-weight: bold; font-size: 1rem; display: inline-block; 
                    box-shadow: 0 4px 10px rgba(37, 211, 102, 0.3);'>
                        💬 Konfirmasi Pesanan ke WhatsApp Admin
                    </a>
                </div>";

                $nama_pelanggan = '';
                $no_whatsapp = '';
                $alamat = '';
                $keterangan = '';
                $id_layanan_terpilih = '';

            } else {
                $pesan = "<div class='alert-gagal'>Gagal mengirim: " . mysqli_error($Connect) . "</div>";
            }
        }
    }
}

$query_layanan = mysqli_query($Connect, "SELECT * FROM layanan");
?>

<section class="header-layanan">
    <p>LAYANAN KONSULTASI & PEMESANAN</p>
    <h1>Ajukan Permintaan Jasa</h1>
    <span>Isi form di bawah ini untuk konsultasi kebutuhan konstruksi dan pengerjaan Anda.</span>
</section>

<section class="form-section">
    <div class="form-container">
        <?= $pesan; ?>

        <form action="" method="POST" enctype="multipart/form-data" class="form-jasa">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_pelanggan" placeholder="Masukkan nama Anda" pattern="[A-Za-z\s]+" title="Nama hanya boleh berisi huruf dan spasi" minlength="3" required value="<?= htmlspecialchars($nama_pelanggan, ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="form-group">
                <label>Nomor WhatsApp / Kontak</label>
                <input type="tel" name="no_whatsapp" placeholder="Contoh: 08123456789" inputmode="numeric" pattern="[0-9]{10,15}" title="Nomor WhatsApp harus angka 10-15 digit" required value="<?= htmlspecialchars($no_whatsapp, ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="form-group">
                <label>Pilih Layanan</label>
                <select name="id_layanan" required>
                    <option value="">-- Pilih Jenis Layanan --</option>
                    <?php while ($lay = mysqli_fetch_assoc($query_layanan)) : ?>
                        <option value="<?= $lay['id_layanan']; ?>" <?= ($lay['id_layanan'] == $id_layanan_terpilih) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($lay['nama_layanan']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Alamat Pengerjaan / Lokasi Survei</label>
                <textarea name="alamat" rows="3" placeholder="Masukkan alamat lengkap lokasi pengerjaan" minlength="10" required><?= htmlspecialchars($alamat, ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="form-group">
                <label>Keterangan Tambahan / Detail Ukuran</label>
                <textarea name="keterangan" rows="3" placeholder="Contoh: Ukuran 3x6 meter, estimasi pengerjaan bulan depan"><?= htmlspecialchars($keterangan, ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="form-group">
                <label>Foto Referensi Desain / Lokasi (Opsional)</label>
                <input type="file" name="foto_referensi">
            </div>

            <button type="submit" name="kirim_permintaan" class="btn-utama btn-submit">Kirim Pengajuan Jasa</button>
        </form>
    </div>
</section>