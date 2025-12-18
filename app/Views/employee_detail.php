<?= $this->extend('layout/page_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <a href="<?= base_url('contact') ?>" class="btn btn-outline-secondary btn-sm mb-4">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Pegawai
            </a>

            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h1 class="h3 mb-0"><?= esc($employee['name']) ?></h1>
                </div>
                <div class="card-body p-5">
                    
                    <div class="row align-items-center mb-4">
                        <div class="col-md-4 text-center">
                            <div class="profile-img-detail mx-auto mb-3" style="width: 150px; height: 150px; border-radius: 50%; background-color: #f0f0f0; overflow: hidden; border: 5px solid #007bff;">
                                <img src="<?= $employee['photo_url'] ?? base_url('images/default-profile.webp') ?>" 
                                     alt="Foto <?= $employee['name'] ?>" 
                                     class="img-fluid" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h2 class="h4 text-primary fw-bold mb-1"><?= esc($employee['position']) ?></h2>
                            <p class="text-muted"><i class="fas fa-envelope me-2"></i> <?= esc($employee['contact']) ?></p>
                            
                            <hr>
                            
                            <h5 class="fw-bold">Tentang Saya</h5>
                            <p class="text-secondary"><?= nl2br(esc($employee['bio'] ?? 'Bio belum tersedia.')) ?></p>
                        </div>
                    </div>
                    
                    <hr>

                    <h5 class="fw-bold text-dark mt-4">Keahlian dan Tanggung Jawab</h5>
                    <ul class="list-unstyled text-secondary">
                        <li><i class="fas fa-check-circle text-success me-2"></i> Menguasai bidang **<?= esc($employee['position']) ?>**.</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Berkomitmen pada inovasi dan kualitas produk.</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Pengalaman kerja di industri lebih dari 5 tahun.</li>
                    </ul>

                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>