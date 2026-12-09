
<?php
include __DIR__ . "/../config/database.php";
$queryLayanan = "SELECT * FROM layanan";
$resultLayanan = mysqli_query($Connect, $queryLayanan);
$queryPortofolio = "
    SELECT portofolio.*, layanan.nama_layanan 
    FROM portofolio 
    LEFT JOIN layanan ON portofolio.id_layanan = layanan.id_layanan 
    ORDER BY portofolio.id_portofolio DESC
";
$resultPortofolio = mysqli_query($Connect, $queryPortofolio);
?>

<section class="header-layanan scroll-animate">
    <p>DOKUMENTASI PROYEK</p>
    <h1>Hasil Pekerjaan Kami</h1>
    <span>Bukti nyata komitmen Rezeki Berkah Utama Group dalam menghadirkan bangunan berkualitas.</span>
</section>

<section class="portofolio-section scroll-animate">
     <div class="portofolio-wrapper">
         <div class="portfolio-filter-container">
             <button class="filter-btn active" onclick="filterSelection('all')">Semua Proyek</button>
            <?php if ($resultLayanan && mysqli_num_rows($resultLayanan) > 0) : ?>
                <?php while ($layanan = mysqli_fetch_assoc($resultLayanan)) : ?>
                    <button class="filter-btn" onclick="filterSelection('layanan-<?= $layanan['id_layanan']; ?>')">
                        <?= htmlspecialchars($layanan['nama_layanan']); ?>
                    </button>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
         <div class="portofolio-container">
            <?php if ($resultPortofolio && mysqli_num_rows($resultPortofolio) > 0) : ?>
                <?php while ($data = mysqli_fetch_assoc($resultPortofolio)) : ?>
                <div class="card-portofolio filter-item layanan-<?= $data['id_layanan']; ?>">
                    <div class="portofolio-img">
                            <?php if (!empty($data['gambar'])) : ?>
                                <img src="gambar/<?= htmlspecialchars($data['gambar']); ?>" alt="<?= htmlspecialchars($data['judul_portofolio'] ?? $data['nama_layanan']); ?>">
                            <?php else : ?>
                             <div class="no-image-portofolio">
                                    <span>Gambar Tidak Tersedia</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="portofolio-content">
                            <span class="badge-kategori"><?= htmlspecialchars($data['nama_layanan'] ?? 'Proyek'); ?></span>
                            <h3><?= htmlspecialchars($data['judul_portofolio'] ?? $data['nama_layanan']); ?></h3>
                            <p><?= htmlspecialchars($data['deskripsi'] ?? 'Dokumentasi pengerjaan proyek oleh tim Rezeki Berkah Utama Group.'); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="portofolio-kosong">
                    <div class="kosong-icon">📁</div>
                    <h3>Belum Ada Dokumentasi Proyek</h3>
                    <p>Dokumentasi hasil pengerjaan proyek akan segera ditampilkan di halaman ini setelah diperbarui oleh admin.</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="portofolio-cta">
            <h2>Tertarik dengan Hasil Pekerjaan Kami?</h2>
            <p>Konsultasikan kebutuhan pembangunan, renovasi, atau pengerjaan proyek Anda bersama Rezeki Berkah Utama Group sekarang.</p>
            <a href="index.php?page=permintaan_jasa" class="btn-ajukan">
                Ajukan Jasa Sekarang
            </a>
        </div>

    </div>
</section>

<script>
function filterSelection(c) {
    var items = document.getElementsByClassName("filter-item");
    var buttons = document.getElementsByClassName("filter-btn");
    for (var i = 0; i < buttons.length; i++) {
        buttons[i].classList.remove("active");
    }
    event.currentTarget.classList.add("active");
    if (c == "all") c = "";
    for (var i = 0; i < items.length; i++) {
        items[i].style.display = "none";
        if (items[i].className.indexOf(c) > -1) {
            items[i].style.display = "block";
        }
    }
}
</script>
<script>
(function () {
    function aktifkanAnimasi() {
        const elements = document.querySelectorAll(".scroll-animate");

        if (!("IntersectionObserver" in window)) {
            elements.forEach(function (element) {
                element.classList.add("show");
            });
            return;
        }

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("show");
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.05
        });

        elements.forEach(function (element) {
            observer.observe(element);
        });
    }

    aktifkanAnimasi();
})();
</script>
