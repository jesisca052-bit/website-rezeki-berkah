<section class="header-layanan">
    <p>PORTAL KLIEN</p>
    <h1>Lacak Proyek Anda</h1>
    <span>Pantau progres pengerjaan pesanan Anda secara real-time.</span>
</section>

<section style="background-color: #f8fafc; padding: 60px 10%; min-height: 60vh;">
    <div style="background: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); max-width: 600px; margin: -100px auto 0; text-align: center; position: relative; z-index: 10;">
        
        <h2 style="font-size: 1.8rem; color: #1e293b; margin-bottom: 15px;">Cek Status Pesanan</h2>
        <p style="color: #64748b; margin-bottom: 30px;">Masukkan Kode Tiket dari admin untuk melihat progres pengerjaan.</p>

<form action="index.php" method="GET" style="display: flex; gap: 10px; justify-content: center; margin-bottom: 20px;">            <input type="hidden" name="page" value="cek_status"> 
            <input type="text" name="kode_tiket" placeholder="Contoh: RZ-001" required 
                   style="padding: 12px 15px; width: 70%; border: 1px solid #cbd5e1; border-radius: 8px; outline: none;">
            <button type="submit" class="btn-utama" style="padding: 12px 25px; border: none; cursor: pointer; border-radius: 8px;">Lacak</button>
        </form>

        <div style="margin-top: 15px; font-size: 0.9rem; color: #94a3b8;">
            Belum memiliki proyek? <a href="index.php?page=permintaan_jasa" style="color: #c59b5f; font-weight: bold; text-decoration: none;">Ajukan Jasa Sekarang</a>
        </div>

        <?php
        if (isset($_GET['kode_tiket'])) {
            $kode = $_GET['kode_tiket'];
            if (!isset($Connect)) { include __DIR__ . "/../config/database.php"; }

            $kode = mysqli_real_escape_string($Connect, $kode);
            $query = "SELECT permintaan_jasa.*, layanan.nama_layanan FROM permintaan_jasa 
                      LEFT JOIN layanan ON permintaan_jasa.id_layanan = layanan.id_layanan 
                      WHERE kode_tiket = '$kode'";
            $result = mysqli_query($Connect, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                $data = mysqli_fetch_assoc($result);
                
            $status_asli = !empty($data['status'])
            ? trim($data['status'])
            : 'Menunggu Konfirmasi';

            $status_proyek = htmlspecialchars($status_asli, ENT_QUOTES, 'UTF-8');
            $status_lower = strtolower($status_asli);

if (strpos($status_lower, 'batal') !== false) {
    $bg_status = '#fee2e2';
    $warna_teks = '#991b1b';

} elseif (strpos($status_lower, 'survei') !== false) {
    $bg_status = '#ede9fe';
    $warna_teks = '#6d28d9';

} elseif ($status_lower === 'selesai') {
    $bg_status = '#d1fae5';
    $warna_teks = '#047857';

} elseif (strpos($status_lower, 'proses') !== false) {
    $bg_status = '#dbeafe';
    $warna_teks = '#1e40af';

} else {

    $bg_status = '#fef3c7';
    $warna_teks = '#b45309';
}

                
                echo '<div style="margin-top: 35px; background: #ffffff; border: 1px solid #e2e8f0; border-top: 5px solid #10b981; padding: 30px; border-radius: 10px; text-align: left; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 25px;">
                            <div style="background: #d1fae5; color: #10b981; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">✓</div>
                            <h3 style="margin: 0; color: #1e293b; font-size: 1.4rem;">Proyek Ditemukan!</h3>
                        </div>
                        
                        <!-- Baris Kode Tiket -->
                        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed #cbd5e1;">
                            <span style="color: #64748b; font-weight: 500;">Kode Tiket</span>
                            <span style="color: #1e293b; font-weight: bold; font-family: monospace; font-size: 1.1rem; background: #f1f5f9; padding: 2px 8px; border-radius: 4px;">'.htmlspecialchars($data['kode_tiket']).'</span>
                        </div>
                        
                        <!-- Baris Nama Klien -->
                        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed #cbd5e1;">
                            <span style="color: #64748b; font-weight: 500;">Nama Klien</span>
                            <span style="color: #1e293b; font-weight: bold;">'.htmlspecialchars($data['nama_pelanggan']).'</span>
                        </div>
                        
                        <!-- Baris Layanan -->
                        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed #cbd5e1;">
                            <span style="color: #64748b; font-weight: 500;">Layanan Dipesan</span>
                            <span style="color: #1e293b; font-weight: bold;">'.htmlspecialchars($data['nama_layanan'] ?? '-').'</span>
                        </div>
                        
                        
<!-- Baris Status -->
<div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 15px 0 0 0; flex-wrap: wrap;">
    <span style="color: #64748b; font-weight: 500;">Status Pengerjaan</span>
    <span style="background: '.$bg_status.'; color: '.$warna_teks.'; padding: 6px 15px; border-radius: 20px; font-size: 0.95rem; font-weight: bold;">
        '.$status_proyek.'
    </span>
</div> 
                      </div>';
            } else {
                echo '<div style="margin-top: 35px; background: #fef2f2; border: 1px solid #fecaca; padding: 25px; border-radius: 10px; text-align: center;">
                        <span style="font-size: 2rem; display: block; margin-bottom: 10px;">🔍</span>
                        <p style="color: #991b1b; margin: 0; font-size: 1.1rem;">
                        <strong>Mohon Maaf!</strong><br>Kode tiket <strong>"'.htmlspecialchars($kode).'"</strong> tidak ditemukan di sistem kami.</p>
                      </div>';
            }
        }
        ?>
    </div>
    <div style="max-width: 900px; margin: 60px auto 0; text-align: center;">
        <h3 style="color: #1e293b; margin-bottom: 30px;">Bagaimana Cara Kerja Kami?</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div style="padding: 20px;">
                <div style="background: #e2e8f0; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-weight: bold; color: #1e293b;">1</div>
                <h4 style="margin-bottom: 10px;">Pengajuan Jasa</h4>
                <p style="font-size: 0.9rem; color: #64748b;">Isi formulir pengajuan melalui website kami.</p>
            </div>
            <div style="padding: 20px;">
                <div style="background: #e2e8f0; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-weight: bold; color: #1e293b;">2</div>
                <h4 style="margin-bottom: 10px;">Survei & Kesepakatan</h4>
                <p style="font-size: 0.9rem; color: #64748b;">Tim menghubungi Anda untuk survei dan negosiasi.</p>
            </div>
            <div style="padding: 20px;">
                <div style="background: #e2e8f0; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-weight: bold; color: #1e293b;">3</div>
                <h4 style="margin-bottom: 10px;">Pengerjaan</h4>
                <p style="font-size: 0.9rem; color: #64748b;">Proyek dikerjakan dan status dapat dilacak di halaman ini.</p>
            </div>
        </div>
    </div>
</section>