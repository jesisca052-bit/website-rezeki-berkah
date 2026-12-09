<?php
include '../config/database.php';

$q_layanan = mysqli_query($Connect, "SELECT COUNT(*) as total FROM layanan");
$d_layanan = mysqli_fetch_assoc($q_layanan);
$q_portofolio = mysqli_query($Connect, "SELECT COUNT(*) as total FROM portofolio");
$d_portofolio = mysqli_fetch_assoc($q_portofolio);
$q_permintaan = mysqli_query($Connect, "SELECT COUNT(*) as total FROM permintaan_jasa");
$d_permintaan = mysqli_fetch_assoc($q_permintaan);
$q_ulasan = mysqli_query($Connect, "SELECT COUNT(*) as total FROM testimoni");
$d_ulasan = mysqli_fetch_assoc($q_ulasan);
$q_terbaru = mysqli_query($Connect, "SELECT permintaan_jasa.*, layanan.nama_layanan 
                                   FROM permintaan_jasa 
                                   LEFT JOIN layanan ON permintaan_jasa.id_layanan = layanan.id_layanan 
                                   ORDER BY permintaan_jasa.id_permintaan DESC LIMIT 5");
?>

<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h2>Dashboard Admin</h2>
        <span>Home / <b>Dashboard</b></span>
    </div>

    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-title">Total Layanan</div>
            <div class="stat-value"><?= $d_layanan['total']; ?></div>
        </div>
        <div class="stat-card green">
            <div class="stat-title">Total Portofolio</div>
            <div class="stat-value"><?= $d_portofolio['total']; ?></div>
        </div>
        <div class="stat-card red">
            <div class="stat-title">Permintaan Jasa</div>
            <div class="stat-value"><?= $d_permintaan['total']; ?></div>
        </div>
        <div class="stat-card yellow">
            <div class="stat-title">Ulasan Klien</div>
            <div class="stat-value"><?= $d_ulasan['total']; ?></div>
        </div>
    </div>

    <div class="welcome-card">
        <div>
            <h3>Selamat datang, Administrator!</h3>
            <p>Anda masuk sebagai pengelola sistem informasi <b>Rezeki Berkah Utama Group</b>. Pantau aktivitas dan data masuk melalui panel di bawah.</p>
        </div>
        <div>
            <span class="badge-online">Online</span>
        </div>
    </div>

    <?php include __DIR__ . '/ad_laporan.php'; ?>

    <div class="dashboard-table-card">
        <div class="dashboard-table-header">
            <h4>📋 Permintaan Jasa Terbaru dari Klien</h4>
            <a href="?page=permintaan">Lihat Semua &rarr;</a>
        </div>
        
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Klien</th>
                        <th>No. WhatsApp</th>
                        <th>Layanan / Pesanan</th>
                        <th>Tanggal Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if (mysqli_num_rows($q_terbaru) > 0) {
                        while ($row = mysqli_fetch_assoc($q_terbaru)) {
                            $nama = $row['nama_pelanggan'] ?? 'Klien';
                            $wa = $row['no_whatsapp'] ?? '-';
                            $layanan = $row['nama_layanan'] ?? 'Layanan Umum';
                            $tanggal = $row['tanggal_permintaan'] ?? '-';
                            
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td style='font-weight: 600; color: #1e293b;'>" . htmlspecialchars($nama) . "</td>";
                            echo "<td style='color: #64748b;'>" . htmlspecialchars($wa) . "</td>";
                            echo "<td style='color: #2563eb; font-weight: 500;'>" . htmlspecialchars($layanan) . "</td>";
                            echo "<td style='color: #64748b; font-size: 0.85rem;'>" . htmlspecialchars($tanggal) . "</td>";
                            echo "<td>
                                    <a href='?page=permintaan' class='btn edit' style='padding: 5px 10px; font-size: 0.8rem;'>Kelola</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='padding: 20px; text-align: center; color: #94a3b8; font-style: italic;'>Belum ada permintaan jasa masuk.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>