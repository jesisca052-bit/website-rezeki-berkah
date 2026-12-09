<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ad_login.php");
    exit();
}
include_once __DIR__ . '/../config/database.php';

$bulan  = max(1, min(12, (int)($_GET['bulan'] ?? date('m'))));
$tahun  = max(2000, min(2100, (int)($_GET['tahun'] ?? date('Y'))));
$export = $_GET['export'] ?? '';
$bln_nama = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
$where = "MONTH(pj.tanggal_permintaan) = $bulan AND YEAR(pj.tanggal_permintaan) = $tahun";
$periode_teks = $bln_nama[$bulan] . " $tahun";
$terlaris = mysqli_query($Connect, "
    SELECT COALESCE(l.nama_layanan, 'Layanan Umum') AS nama_layanan, COUNT(pj.id_permintaan) AS jml
    FROM permintaan_jasa pj LEFT JOIN layanan l ON pj.id_layanan = l.id_layanan
    WHERE $where GROUP BY pj.id_layanan, l.nama_layanan ORDER BY jml DESC
");
$rincian = mysqli_query($Connect, "
    SELECT pj.*, COALESCE(l.nama_layanan, 'Layanan Umum') AS nama_layanan
    FROM permintaan_jasa pj LEFT JOIN layanan l ON pj.id_layanan = l.id_layanan
    WHERE $where ORDER BY pj.id_permintaan DESC
");
$total_data = $rincian ? mysqli_num_rows($rincian) : 0;

if ($export === 'excel') {
    while (ob_get_level() > 0) ob_end_clean();
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=\"Laporan_Bulanan_" . date('Ymd_His') . ".xls\"");
    echo "\xEF\xBB\xBF<h3>REZEKI BERKAH UTAMA GROUP - LAPORAN BULANAN</h3><p>Periode: " . htmlspecialchars($periode_teks) . " | Total: $total_data</p>";
    echo "<table border='1'><tr><th>No</th><th>Nama Pelanggan</th><th>No WA</th><th>Layanan</th><th>Tanggal</th><th>Status</th></tr>";
    $n = 1;
    while ($r = mysqli_fetch_assoc($rincian)) {
        echo "<tr><td>" . $n++ . "</td><td>" . htmlspecialchars($r['nama_pelanggan'] ?? '-') . "</td><td style='mso-number-format:\\@'>" . htmlspecialchars($r['no_whatsapp'] ?? '-') . "</td><td>" . htmlspecialchars($r['nama_layanan']) . "</td><td>" . htmlspecialchars($r['tanggal_permintaan'] ?? '-') . "</td><td>" . htmlspecialchars($r['status'] ?? '-') . "</td></tr>";
    }
    echo "</table>";
    exit;
}
$q_excel = http_build_query(['export' => 'excel', 'bulan' => $bulan, 'tahun' => $tahun]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Bulanan</title>
<style>
body{
font-family:Arial,sans-serif;
margin:20px;
color:#1e293b;
background:#f8fafc}

.box{
  background:#fff;
  padding:18px;
  border:1px solid #e2e8f0;
  border-radius:10px;
  margin-bottom:16px}
table{
  width:100%;
  border-collapse:collapse;
  font-size:13px;
  margin-top:8px}
th,td{border:1px solid #cbd5e1;padding:8px;text-align:left} th{background:#1f2d3d;color:#fff}
.btn{padding:8px 14px;border-radius:6px;text-decoration:none;color:#fff;font-size:13px;border:0;cursor:pointer;display:inline-block}
.b-blue{background:#2563eb}.b-red{background:#dc2626}.b-green{background:#16a34a}

@media print{.no-print{display:none!important}body{background:#fff;margin:0}.box{border:0}}
</style>
</head>
<body>

<div class="box">
  <h3>Laporan Permintaan Jasa Bulanan</h3>
  <p>Periode: <strong><?= htmlspecialchars($periode_teks) ?></strong> | Total: <strong><?= $total_data ?></strong></p>
  <form method="GET" class="no-print" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
    <select name="bulan">
      <?php foreach($bln_nama as $k=>$v): ?>
        <option value="<?=$k?>" <?=$bulan===$k?'selected':''?>><?=$v?></option>
        <?php endforeach; ?></select>
    <select name="tahun">
      <?php for($y=date('Y');$y>=date('Y')-4;$y--): ?>
        <option value="<?=$y?>" <?=$tahun===$y?'selected':''?>><?=$y?></option>
        <?php endfor; ?></select>
    <button class="btn b-blue" type="submit">Tampilkan</button>
    <button class="btn b-red" type="button" onclick="window.print()">Unduh PDF</button>
    <a class="btn b-green" href="laporan_bulanan.php?<?= htmlspecialchars($q_excel) ?>">Unduh Excel</a>
    <a class="btn b-blue" href="ad_index.php?page=beranda">Kembali</a>
  </form>
</div>
<div class="box">
  <h4>Layanan / Barang Terlaris (Bulanan)</h4>
  <table><tr><th>No</th><th>Layanan</th><th>Jumlah</th></tr>
  <?php $i=1; if ($terlaris && mysqli_num_rows($terlaris)>0): while($t=mysqli_fetch_assoc($terlaris)): ?>
    <tr><td><?= $i++ ?></td><td><?= htmlspecialchars($t['nama_layanan']) ?></td><td><?= (int)$t['jml'] ?></td></tr>
  <?php endwhile; else: ?><tr><td colspan="3">Belum ada data.</td></tr><?php endif; ?>
  </table>
</div>
<div class="box">
  <h4>Rincian Permintaan</h4>
  <table>
    <tr>
    <th>No</th>
    <th>Nama Klien</th>
    <th>Layanan</th>
    <th>Tanggal</th>
    <th>Status</th>
  </tr>
  <?php $j=1; if ($total_data>0): mysqli_data_seek($rincian,0); while($r=mysqli_fetch_assoc($rincian)): ?>
    <tr><td><?= $j++ ?></td><td><?= htmlspecialchars($r['nama_pelanggan'] ?? '-') ?></td>
    <td><?= htmlspecialchars($r['nama_layanan']) ?></td>
    <td><?= htmlspecialchars($r['tanggal_permintaan'] ?? '-') ?></td>
    <td><?= htmlspecialchars($r['status'] ?? '-') ?></td></tr>
  <?php endwhile; else: ?><tr><td colspan="5">Belum ada data.</td></tr><?php endif; ?>
  </table>
</div>
</body>
</html>