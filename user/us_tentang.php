
<section class="header-layanan scroll-animate">
    <p>TENTANG KAMI</p>
    <h1>Mengenal Rezeki Berkah</h1>
    <span>Dedikasi kami dalam memberikan hasil konstruksi dan pengerjaan terbaik untuk Anda.</span>
</section>
<section class="tentang-detail scroll-animate">
    <div class="tentang-detail-container">
        <div class="tentang-profil">
            <p class="section-subtitle">Profil Usaha</p>
            <h2>Rezeki Berkah Utama Group</h2>
            <p>
                Kami adalah penyedia jasa bengkel las, konstruksi, dan pembangunan yang berpengalaman melayani berbagai kebutuhan perumahan maupun komersial. Kami berfokus pada ketahanan material, kerapian pengerjaan, dan kepuasan pelanggan.
            </p>
            <p>
                Dengan didukung oleh tenaga ahli yang terampil, kami siap mewujudkan hunian yang aman, kokoh, dan bernilai estetika tinggi.
            </p>
        </div>
        <div class="tentang-keunggulan">
            <div class="card-keunggulan">
                <h3>Material Berkualitas</h3>
                <p>Menggunakan bahan baku besi, baja ringan, dan perlengkapan standar terbaik yang tahan lama.</p>
            </div>
            <div class="card-keunggulan">
                <h3>Pengerjaan Presisi</h3>
                <p>Hasil las rapi, simetris, dan kokoh melalui proses pengukuran yang teliti.</p>
            </div>
            <div class="card-keunggulan">
                <h3>Tepat Waktu</h3>
                <p>Komitmen penyelesaian proyek sesuai dengan estimasi waktu yang disepakati.</p>
            </div>
        </div>
    </div>
</section>

<section class="scroll-animate" style="background-color: #1e293b; padding: 60px 10%; margin-top: 50px;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-around; text-align: center; gap: 30px;">
        
        <div style="color: #ffffff;">
            <h2 style="font-size: 3rem; color: #c59b5f; margin: 0;">50+</h2>
            <p style="font-size: 1.1rem; margin-top: 10px; color: #cbd5e1;">Proyek Selesai</p>
        </div>

        <div style="color: #ffffff;">
            <h2 style="font-size: 3rem; color: #c59b5f; margin: 0;">15+</h2>
            <p style="font-size: 1.1rem; margin-top: 10px; color: #cbd5e1;">Tenaga Ahli</p>
        </div>

        <div style="color: #ffffff;">
            <h2 style="font-size: 3rem; color: #c59b5f; margin: 0;">100%</h2>
            <p style="font-size: 1.1rem; margin-top: 10px; color: #cbd5e1;">Klien Puas</p>
        </div>

        <div style="color: #ffffff;">
            <h2 style="font-size: 3rem; color: #c59b5f; margin: 0;">5</h2>
            <p style="font-size: 1.1rem; margin-top: 10px; color: #cbd5e1;">Tahun Pengalaman</p>
        </div>

    </div>
</section>

<section class="scroll-animate" style="background-color: #f8fafc; padding: 80px 10%; text-align: center;">
    <div style="background: #ffffff; padding: 50px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); max-width: 800px; margin: 0 auto; border-top: 5px solid #c59b5f;">
        <h2 style="font-size: 2rem; color: #1e293b; margin-bottom: 20px;">Wujudkan Bangunan Impian Anda Bersama Kami</h2>
        <p style="color: #64748b; font-size: 1.1rem; line-height: 1.6; margin-bottom: 30px;">
            Jangan ragu untuk berkonsultasi mengenai kebutuhan renovasi, konstruksi baja, atau pengelasan. Tim kami siap memberikan solusi terbaik dengan harga yang transparan.
        </p>
<a href="https://wa.me/6282280441022?text=Halo%20Tim%20Rezeki%20Berkah,%20saya%20ingin%20berkonsultasi%20mengenai%20kebutuhan%20pembangunan/renovasi%20saya." target="_blank" class="btn-utama" style="padding: 15px 35px; font-size: 1.1rem; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
            Mulai Konsultasi via WhatsApp
        </a>    </div>
</section>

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
