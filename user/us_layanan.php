<?php
include "config/database.php";
$query = "SELECT * FROM layanan";
$result = mysqli_query($Connect, $query);
?>
<section class="header-layanan scroll-animate">
    <p>LAYANAN KAMI</p>
    <h1>Solusi Sesuai Kebutuhan Anda</h1>
    <span>Kami menyediakan berbagai layanan untuk kebutuhan pembangunan dan pengerjaan Anda.</span>
</section>

<section class="layanan scroll-animate">
    <div class="layanan-container">
        <?php while ($data = mysqli_fetch_assoc($result)) : ?>
            <div class="card-layanan">
                <?php if (!empty($data['gambar'])) : ?>
                    <img src="gambar/<?= htmlspecialchars($data['gambar']); ?>" alt="<?= htmlspecialchars($data['nama_layanan']); ?>">
                <?php endif; ?>

                <div class="card-content">
                    <h2><?= htmlspecialchars($data['nama_layanan']); ?></h2>
                    <p><?= htmlspecialchars($data['deskripsi']); ?></p>
                    <a href="index.php?page=detail_layanan&id=<?= $data['id_layanan']; ?>" class="btn-utama">Lihat Layanan</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const animatedElements = document.querySelectorAll(".scroll-animate");

    if (!("IntersectionObserver" in window)) {
        animatedElements.forEach(function (element) {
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
        threshold: 0.10
    });
    animatedElements.forEach(function (element) {
        observer.observe(element);
    });
});
</script>


