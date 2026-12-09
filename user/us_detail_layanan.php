<?php
include __DIR__ . "/../config/database.php";

if (!isset($_GET['id'])) {
    echo "<div style='padding: 100px 10%; text-align: center;'><h2 style='color: #1e293b;'>Layanan tidak ditemukan.</h2></div>";
    exit;
}
$id = mysqli_real_escape_string($Connect, $_GET['id']);

$query = "SELECT * FROM layanan WHERE id_layanan = '$id'";
$result = mysqli_query($Connect, $query);
$data = mysqli_fetch_assoc($result);
if (!$data) {
    echo "<div style='padding: 100px 10%; text-align: center;'><h2 style='color: #1e293b;'>Layanan tidak ditemukan.</h2></div>";
    exit;
}

?>
<style>
    header, nav, .header, .navbar {
        background-color: #1e293b !important;
        position: relative !important;
        z-index: 1000 !important;
    }
    header a, nav a, .navbar a {
        color: #ffffff !important;
    }
    .detail-layanan {
        padding: 60px 10%;
        background-color: #ffffff;
        min-height: 70vh;
    }
    .detail-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
    }
    .detail-gambar img {
        width: 100%;
        max-height: 450px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }
    .detail-content .section-subtitle  {
        color: #d97706;
        font-weight: 700;
        letter-spacing: 1px;
        font-size: 0.9rem;
        margin-bottom: 10px;
    }
    .detail-content h1 {
        font-size: 2.5rem;
        color: #1e293b;
        margin-top: 0;
        margin-bottom: 20px;
        line-height: 1.2;
    }
    .detail-content p {
        color: #475569;
        line-height: 1.8;
        font-size: 1.05rem;
        margin-bottom: 30px;
    }
    .cta-box {
        background: #f8fafc;
        padding: 25px;
        border-radius: 12px;
        border-left:  4px solid #d97706;
        margin-top: 20px;
    }
    .cta-box h3 {
        margin: 0 0 8px 0;
        color: #1e293b;
        font-size: 1.2rem;
    }
    .cta-box p {
        margin: 0 0 15px 0;
        font-size: 0.95rem;
        color: #64748b;
    }

    @media (max-width: 768px) {
        .detail-container {
            grid-template-columns: 1fr;
            gap: 30px;
        }
    }
</style>
<section class="detail-layanan">
    <div class="detail-container">

        <div class="detail-gambar">
            <?php if (!empty($data['gambar'])) : ?>
                <img 
                    src="gambar/<?php echo htmlspecialchars($data['gambar']); ?>"
                    alt="<?php echo htmlspecialchars($data['nama_layanan']); ?>"
                >
            <?php else : ?>
                <img 
                    src="https://images.unsplash.com/photo-1541888946425-d0fbb18f2f4c?auto=format&fit=crop&w=800&q=80" 
                    alt="Default Gambar"
                >
            <?php endif; ?>
        </div>

        <div class="detail-content">
            <p class="section-subtitle">LAYANAN KAMI</p>
            <h1><?php echo htmlspecialchars($data['nama_layanan']); ?></h1>
            <p><?php echo nl2br(htmlspecialchars($data['deskripsi'])); ?></p>
            <div class="cta-box">
                <h3>Butuh layanan ini?</h3>
                <p>Ajukan permintaan jasa dan sampaikan kebutuhan Anda kepada kami.</p>
                <a href="index.php?page=permintaan_jasa&id=<?php echo $data['id_layanan']; ?>" class="btn-utama">
                    Ajukan Jasa
                </a>
            </div>
        </div>

    </div>
</section>