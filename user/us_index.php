<?php
if (!isset($Connect)) {
    include __DIR__ . "/../config/database.php";
    
}
$queryPortofolio = "SELECT portofolio.*, layanan.nama_layanan 
          FROM portofolio 
          LEFT JOIN layanan ON portofolio.id_layanan = layanan.id_layanan 
          ORDER BY portofolio.id_portofolio DESC LIMIT 6";
$resultPortofolio = mysqli_query($Connect, $queryPortofolio);
?>
<section class="main hero-slider scroll-animate">
    <div class="hero-slides">
        <div class="hero-slide active"
             style="background-image: url('gambar/beranda1.jpg');">
        </div>

        <div class="hero-slide"
             style="background-image: url('gambar/beranda2.jpg');">
        </div>

        <div class="hero-slide"
             style="background-image: url('gambar/beranda3.png');">
        </div>
    </div>

    <div class="hero-content">
        <p class="main-subtitle">REZEKI BERKAH UTAMA GROUP</p>
        <h1>Solusi Terpercaya Untuk Kebutuhan Bangunan Anda</h1>
        <p>
            Kami menyediakan berbagai layanan pembangunan dan pengerjaan
            sesuai kebutuhan Anda dengan standar profesional.
        </p>

        <div class="hero-button">
            <a href="index.php?page=layanan" class="btn-utama">
                Lihat Layanan
            </a>
            <a href="index.php?page=permintaan_jasa" class="btn-kedua">
                Ajukan Permintaan Jasa
            </a>
        </div>
    </div>

    <button type="button" class="hero-arrow hero-prev"
            aria-label="Foto sebelumnya">&#10094;</button>
    <button type="button" class="hero-arrow hero-next"
            aria-label="Foto berikutnya">&#10095;</button>

    <div class="hero-dots">
        <button type="button" class="hero-dot active"
                aria-label="Foto 1"></button>
        <button type="button" class="hero-dot"
                aria-label="Foto 2"></button>
        <button type="button" class="hero-dot"
                aria-label="Foto 3"></button>
    </div>
</section>
<section class="scroll-animate" style="background-color: #f8fafc; padding: 60px 10%; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
    <div style="text-align: center; margin-bottom: 40px;">
        <p class="section-subtitle" style="color: #d97706; font-weight: bold; font-size: 0.9rem; letter-spacing: 1px;">EDUKASI & BERITA TERBARU</p>
        <h2 style="font-size: 2.2rem; color: #1e293b; margin-top: 10px;">Wawasan & Artikel Konstruksi</h2>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; align-items: start; max-width: 1200px; margin: 0 auto;">
        
        <div style="position: relative; background: #000; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); height: 400px;" id="sliderContainer">
            <div class="news-slide" style="position: absolute; width: 100%; height: 100%; opacity: 1; transition: opacity 0.8s ease-in-out; display: flex; align-items: flex-end; background: linear-gradient(to top, rgba(0,0,0,0.85), transparent), url('gambar/wawasan1.jpg') center/cover no-repeat; padding: 30px; box-sizing: border-box;">
                <div>
                    <span style="background: #3b82f6; color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold;">Material Bangunan</span>
                    <h3 style="color: #fff; font-size: 1.4rem; margin: 10px 0 8px 0; line-height: 1.3;">Inovasi Baja Ringan dan Solusi Bangunan Tahan Gempa</h3>
                    <p style="color: #cbd5e1; font-size: 0.9rem; margin-bottom: 12px;">Penggunaan struktur rangka baja ringan kini makin diminati untuk menjamin keamanan bangunan di daerah rawan bencana...</p>
                    <a href="https://www.megabaja.co.id/inovasi-rangka-baja-ringan-pada-sistem-bangunan-modern-dan-ketahanan-gempa-global/" target="_blank" rel="noopener noreferrer" style="display: inline-block; background: #d97706; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; font-weight: 600;">Baca Berita Selengkapnya &rarr;</a>
                </div>
            </div>

            <div class="news-slide" style="position: absolute; width: 100%; height: 100%; opacity: 0; transition: opacity 0.8s ease-in-out; display: flex; align-items: flex-end; background: linear-gradient(to top, rgba(0,0,0,0.85), transparent), url('gambar/wawasan2.jpg') center/cover no-repeat; padding: 30px; box-sizing: border-box;">
                <div>
                    <span style="background: #10b981; color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold;">Renovasi Rumah</span>
                    <h3 style="color: #fff; font-size: 1.4rem; margin: 10px 0 8px 0; line-height: 1.3;">Panduan Hemat Biaya Renovasi Rumah Tanpa Mengurangi Kualitas</h3>
                    <p style="color: #cbd5e1; font-size: 0.9rem; margin-bottom: 12px;">Langkah efisien menghitung anggaran serta memilih bahan material terbaik agar renovasi tidak membengkak...</p>
                    <a href="https://artikel.rumah123.com/wp-content/uploads/sites/41/2023/05/31095252/Plafon-PVC-dengan-Tampilan-Eksklusif.jpg" target="_blank" rel="noopener noreferrer" style="display: inline-block; background: #d97706; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; font-weight: 600;">Baca Berita Selengkapnya &rarr;</a>
                </div>
            </div>

            <div class="news-slide" style="position: absolute; width: 100%; height: 100%; opacity: 0; transition: opacity 0.8s ease-in-out; display: flex; align-items: flex-end; background: linear-gradient(to top, rgba(0,0,0,0.85), transparent), url('gambar/wawasan3.png') center/cover no-repeat; padding: 30px; box-sizing: border-box;">
                <div>
                    <span style="background: #ec4899; color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold;">Interior & Plafon</span>
                    <h3 style="color: #fff; font-size: 1.4rem; margin: 10px 0 8px 0; line-height: 1.3;">Tren Plafon PVC Minimalis: Tahan Air, Anti Rayap & Elegan</h3>
                    <p style="color: #cbd5e1; font-size: 0.9rem; margin-bottom: 12px;">Solusi interior masa kini untuk mengatasi masalah plafon rembes dan rapuh akibat cuaca...</p>
                    <a href="https://www.detik.com/properti/tips-dan-panduan/d-8443173/plafon-rumah-bertingkat-rembes-saat-hujan-ini-biang-keroknya" target="_blank" rel="noopener noreferrer" style="display: inline-block; background: #d97706; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; font-weight: 600;">Baca Berita Selengkapnya &rarr;</a>
                </div>
            </div>

            <button onclick="changeSlide(-1)" style="position: absolute; top: 50%; left: 15px; transform: translateY(-50%); background: rgba(0,0,0,0.5); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; z-index: 5;">&#10094;</button>
            <button onclick="changeSlide(1)" style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); background: rgba(0,0,0,0.5); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; z-index: 5;">&#10095;</button>
        </div>

        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="portal-card">
                <span style="color: #3b82f6; font-size: 0.75rem; font-weight: bold;">Konstruksi Bangunan</span>
                <h4 style="color: #1e293b; font-size: 1rem; margin: 6px 0 8px 0; line-height: 1.4;">Standar Keamanan Pondasi Rumah Bertingkat</h4>
                <a href="https://jasatukang.co.id/bagaimana-cara-buat-pondasi-kuat-untuk-rumah-tingkat/" target="_blank" rel="noopener noreferrer" style="color: #d97706; font-size: 0.85rem; font-weight: bold; text-decoration: none;">Baca Artikel Kompas &rarr;</a>
            </div>

            <div class="portal-card">
                <span style="color: #10b981; font-size: 0.75rem; font-weight: bold;">Perawatan Rumah</span>
                <h4 style="color: #1e293b; font-size: 1rem; margin: 6px 0 8px 0; line-height: 1.4;">Cara Mudah Mengatasi Atap Bocor Sebelum Musim Hujan Tiba</h4>
                <a href="https://www.liputan6.com/hot/read/8308453/hal-yang-perlu-dicek-di-plafon-sebelum-hujan-datang-ini-6-bagian-yang-tak-boleh-diabaikan#google_vignette" target="_blank" rel="noopener noreferrer" style="color: #d97706; font-size: 0.85rem; font-weight: bold; text-decoration: none;">Baca Artikel CNN &rarr;</a>
            </div>
        </div>

    </div>
</section>
<script>
    //slide untuk berita
    let currentSlide = 0;
    const slides = document.querySelectorAll('.news-slide');

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.style.opacity = (i === index) ? '1' : '0';
        });
    }

    function changeSlide(direction) {
        currentSlide = (currentSlide + direction + slides.length) % slides.length;
        showSlide(currentSlide);
    }
    //ini untuk otomatis ganti slide 
    setInterval(() => {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }, 4000);
    // muncul animasi saat buka layar
    document.addEventListener("DOMContentLoaded", function () {
        const animatedElements = document.querySelectorAll('.scroll-animate');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                }
            });
        }, {
            threshold: 0.10
        });

        animatedElements.forEach(el => observer.observe(el));
    });
    //tutup popupulasan jka ad di halamn
function tutupPopupUlasan() {
    const popup = document.getElementById('popupUlasan');

    if (popup) {
        popup.remove();
    }
}

const heroSection = document.querySelector('.hero-slider');

if (heroSection) {
    const heroSlides = heroSection.querySelectorAll('.hero-slide');
    const heroDots = heroSection.querySelectorAll('.hero-dot');
    const heroPrev = heroSection.querySelector('.hero-prev');
    const heroNext = heroSection.querySelector('.hero-next');

    let heroIndex = 0;
    let heroTimer;

    function showHeroSlide(index) {
        heroIndex = (index + heroSlides.length) % heroSlides.length;

        heroSlides.forEach((slide, i) => {
            slide.classList.toggle('active', i === heroIndex);
        });

        heroDots.forEach((dot, i) => {
            dot.classList.toggle('active', i === heroIndex);
        });
    }
//ini untuk otomatis scroll di foto
    function startHeroTimer() {
        clearInterval(heroTimer);
        heroTimer = setInterval(() => {
            showHeroSlide(heroIndex + 1);
        }, 4000);
    }
//untuk tombol panah kanan kirii
    heroNext.addEventListener('click', () => {
        showHeroSlide(heroIndex + 1);
        startHeroTimer();
    });

    heroPrev.addEventListener('click', () => {
        showHeroSlide(heroIndex - 1);
        startHeroTimer();
    });

    heroDots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            showHeroSlide(i);
            startHeroTimer();
        });
    });

    startHeroTimer();
}
</script>
<?php
require __DIR__ . '/us_testimoni.php';
?>
