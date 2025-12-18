<?= $this->extend('layout/page_layout') ?>

<?= $this->section('content') ?>

<section class="bg-primary text-white py-4 mb-5">
    <div class="container text-center">
        <h2 class="display-4 fw-bold">Produk Unggulan CV Sumber Jaya</h2>
        <p class="lead">Solusi Bahan Baku Berkualitas Tinggi untuk Efisiensi Manufaktur Anda.</p>
    </div>
</section>

<div class="container">
    <div class="row mb-5">
        <div class="col-md-12">
            <h3 class="h4 text-secondary mb-3">Filosofi Produk Kami</h3>
            <p class="lead text-dark">
                Kami berkomitmen menyediakan bahan baku yang tidak hanya memenuhi standar industri, tetapi juga mendorong inovasi dan keberlanjutan. Setiap produk telah melewati uji kualitas yang ketat.
            </p>
            <hr>
        </div>
    </div>

    <div class="row align-items-center mb-5 pb-4 border-bottom">
        <div class="col-md-5 mb-4 mb-md-0">
            <div class="bg-light rounded overflow-hidden shadow-sm" style="min-height: 300px;">
                <img src="<?= base_url('images/alumunium.webp') ?>" alt="Material Komposit" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </div>
        <div class="col-md-7">
            <span class="badge bg-primary mb-2">#SolusiA</span>
            <h3 class="h2 text-primary fw-bold">Material Komposit bagus Tingkat Lanjut</h3>
            <p class="text-secondary">
                Material komposit ringan dengan rasio kekuatan-terhadap-berat yang superior, ideal untuk industri otomotif, dirgantara, dan konstruksi modern. Meningkatkan efisiensi bahan bakar dan daya tahan struktur.
            </p>
            <ul class="list-unstyled">
                <li><i class="fas fa-check-circle text-success me-2"></i> Tahan Panas dan Korosi Tinggi</li>
                <li><i class="fas fa-check-circle text-success me-2"></i> Bobot Ringan, Kekuatan Maksimal</li>
                <li><i class="fas fa-check-circle text-success me-2"></i> Ramah Lingkungan (Daur Ulang)</li>
            </ul>
            <a href="#" class="btn btn-outline-primary mt-3">Detail & Spesifikasi Teknis <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>

    <div class="row align-items-center mb-5 pb-4 border-bottom">
        <div class="col-md-7 order-md-1 order-2">
            <span class="badge bg-success mb-2">#SolusiB</span>
            <h3 class="h2 text-primary fw-bold">Resin Polimer Berkualitas Food-Grade</h3>
            <p class="text-secondary">
                Resin polimer murni, diproses secara khusus untuk memenuhi standar ketat industri pengemasan makanan dan farmasi. Bebas BPA dan menjamin keamanan produk akhir.
            </p>
            <ul class="list-unstyled">
                <li><i class="fas fa-check-circle text-success me-2"></i> Bersertifikasi Food-Grade</li>
                <li><i class="fas fa-check-circle text-success me-2"></i> Kekuatan Mekanis Superior</li>
                <li><i class="fas fa-check-circle text-success me-2"></i> Kemudahan Pemrosesan Injeksi</li>
            </ul>
            <a href="#" class="btn btn-outline-primary mt-3">Lihat Katalog Produk <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
        <div class="col-md-5 order-md-2 order-1 mb-4 mb-md-0">
            <div class="bg-light rounded overflow-hidden shadow-sm" style="min-height: 300px;">
                <img src="<?= base_url('images/resin.webp') ?>" alt="Resin Polimer" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </div>
    </div>

    <div class="row align-items-center mb-5 pb-4">
        <div class="col-md-5 mb-4 mb-md-0">
            <div class="bg-light rounded overflow-hidden shadow-sm" style="min-height: 300px;">
                <img src="<?= base_url('images/aditifkimia.webp') ?>" alt="Aditif Kimia" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </div>
        <div class="col-md-7">
            <span class="badge bg-info mb-2">#SolusiC</span>
            <h3 class="h2 text-primary fw-bold">Aditif Kimia Penunjang Proses Manufaktur</h3>
            <p class="text-secondary">
                Rangkaian aditif khusus yang dirancang untuk meningkatkan kecepatan proses, mengurangi limbah, dan memperbaiki hasil akhir produk Anda (misalnya: *plasticizer*, zat pewarna stabil, *UV stabilizer*).
            </p>
            <ul class="list-unstyled">
                <li><i class="fas fa-check-circle text-success me-2"></i> Mempercepat Waktu Siklus Produksi</li>
                <li><i class="fas fa-check-circle text-success me-2"></i> Meningkatkan Durabilitas Produk</li>
                <li><i class="fas fa-check-circle text-success me-2"></i> Ketersediaan Suplai Stabil</li>
            </ul>
            <a href="#" class="btn btn-outline-primary mt-3">Hubungi Konsultan Kami <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
    
</div>
<?= $this->endSection() ?>