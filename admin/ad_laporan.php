<?php
$d_mingguan = mysqli_fetch_assoc(mysqli_query($Connect, "SELECT COUNT(*) AS total FROM permintaan_jasa WHERE YEARWEEK(tanggal_permintaan, 1) = YEARWEEK(CURDATE(), 1)"))['total'] ?? 0;
$d_bulanan  = mysqli_fetch_assoc(mysqli_query($Connect, "SELECT COUNT(*) AS total FROM permintaan_jasa WHERE MONTH(tanggal_permintaan) = MONTH(CURDATE()) AND YEAR(tanggal_permintaan) = YEAR(CURDATE())"))['total'] ?? 0;
$d_tahunan  = mysqli_fetch_assoc(mysqli_query($Connect, "SELECT COUNT(*) AS total FROM permintaan_jasa WHERE YEAR(tanggal_permintaan) = YEAR(CURDATE())"))['total'] ?? 0;
$top_layanan = mysqli_query($Connect, "
    SELECT COALESCE(l.nama_layanan, 'Layanan Umum') AS nama_layanan, COUNT(pj.id_permintaan) AS jml
    FROM permintaan_jasa pj LEFT JOIN layanan l ON pj.id_layanan = l.id_layanan
    GROUP BY pj.id_layanan, l.nama_layanan ORDER BY jml DESC LIMIT 5
");
?>
<div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:18px;margin-bottom:20px">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px">
    <strong>Rekap Laporan &amp; Layanan Terlaris</strong>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <a href="laporan_mingguan.php" style="padding:7px 12px;background:#2563eb;color:#fff;border-radius:6px;text-decoration:none;font-size:12px">Mingguan</a>
      <a href="laporan_bulanan.php" style="padding:7px 12px;background:#16a34a;color:#fff;border-radius:6px;text-decoration:none;font-size:12px">Bulanan</a>
      <a href="laporan_tahunan.php" style="padding:7px 12px;background:#dc2626;color:#fff;border-radius:6px;text-decoration:none;font-size:12px">Tahunan</a>
    </div>
  </div>
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:14px;text-align:center">
    <div style="background:#f8fafc;padding:12px;border-radius:8px;border:1px solid #e2e8f0"><small>Minggu Ini</small><div style="font-size:22px;font-weight:700"><?= (int)$d_mingguan ?></div></div>
    <div style="background:#f8fafc;padding:12px;border-radius:8px;border:1px solid #e2e8f0"><small>Bulan Ini</small><div style="font-size:22px;font-weight:700"><?= (int)$d_bulanan ?></div></div>
    <div style="background:#f8fafc;padding:12px;border-radius:8px;border:1px solid #e2e8f0"><small>Tahun Ini</small><div style="font-size:22px;font-weight:700"><?= (int)$d_tahunan ?></div></div>
  </div>
  <table style="width:100%;border-collapse:collapse;font-size:12px">
    <tr><th style="border:1px solid #e2e8f0;padding:8px;background:#1f2d3d;color:#fff;text-align:left">No</th><th style="border:1px solid #e2e8f0;padding:8px;background:#1f2d3d;color:#fff;text-align:left">Layanan / Barang Terlaris</th><th style="border:1px solid #e2e8f0;padding:8px;background:#1f2d3d;color:#fff;text-align:left">Jumlah</th></tr>
    <?php $no=1; if ($top_layanan && mysqli_num_rows($top_layanan)>0): while($row=mysqli_fetch_assoc($top_layanan)): ?>
      <tr><td style="border:1px solid #e2e8f0;padding:8px"><?= $no++ ?></td><td style="border:1px solid #e2e8f0;padding:8px"><?= htmlspecialchars($row['nama_layanan']) ?></td><td style="border:1px solid #e2e8f0;padding:8px"><?= (int)$row['jml'] ?></td></tr>
    <?php endwhile; else: ?><tr><td colspan="3" style="border:1px solid #e2e8f0;padding:8px;text-align:center">Belum ada data.</td></tr><?php endif; ?>
  </table>
</div>