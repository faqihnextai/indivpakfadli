<?= $this->extend('layout/page_layout') ?>

<?= $this->section('content') ?>

<section class="bg-light py-5 mb-4 border-bottom">
    <div class="container text-center">
        <h2 class="display-4 fw-bold text-primary">Tim Kompeten CV Sumber Jaya</h2>
        <p class="lead text-secondary">
            Kenali individu-individu berdedikasi dan ahli yang menggerakkan inovasi dan kualitas produk kami.
        </p>
    </div>
</section>

<div class="container pb-5">
    
    <form action="<?= base_url('contact') ?>" method="get" class="mb-5">
        <div class="row g-3 align-items-end">
            
            <div class="col-md-6 col-lg-4">
                <label for="position" class="form-label fw-bold">Filter Jabatan:</label>
                <select name="position" id="position" class="form-select form-control-lg">
                    <option value="all">-- Semua Jabatan --</option>
                    <?php 
                    // Pastikan $unique_positions tersedia dari controller
                    if (!empty($unique_positions) && is_array($unique_positions)):
                        foreach ($unique_positions as $position): ?>
                            <option value="<?= esc($position) ?>"
                                <?= (isset($active_position) && $active_position === $position) ? 'selected' : '' ?>>
                                <?= esc($position) ?>
                            </option>
                        <?php endforeach; 
                    endif;
                    ?>
                </select>
            </div>

            <div class="col-md-6 col-lg-4">
                <label for="sort" class="form-label fw-bold">Urutkan Berdasarkan:</label>
                <select name="sort" id="sort" class="form-select form-control-lg">
                    <option value="name_asc" <?= (isset($active_sort) && $active_sort === 'name_asc') ? 'selected' : '' ?>>Nama (A-Z)</option>
                    <option value="name_desc" <?= (isset($active_sort) && $active_sort === 'name_desc') ? 'selected' : '' ?>>Nama (Z-A)</option>
                    <option value="position_asc" <?= (isset($active_sort) && $active_sort === 'position_asc') ? 'selected' : '' ?>>Jabatan (A-Z)</option>
                    <option value="position_desc" <?= (isset($active_sort) && $active_sort === 'position_desc') ? 'selected' : '' ?>>Jabatan (Z-A)</option>
                </select>
            </div>
            
            <div class="col-md-12 col-lg-4">
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-search me-1"></i> Terapkan
                </button>
            </div>
        </div>
    </form>
    <div class="row">

        <?php 
        // Cek apakah variabel $employees ada dan tidak kosong
        if (!empty($employees) && is_array($employees)) : 
        ?>
            
            <?php foreach ($employees as $employee) : ?>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="<?= base_url('employee/' . $employee['id']) ?>" class="text-decoration-none d-block h-100">
                        <div class="card h-100 shadow-sm border-0 text-center team-card hover-lift">
                            <div class="card-body p-4">
                                
                                <div class="profile-img-container mx-auto mb-3" style="width: 120px; height: 120px; border-radius: 50%; background-color: #f0f0f0; overflow: hidden; border: 3px solid #007bff;">
                                    <img src="<?= $employee['photo_url'] ?? base_url('images/default-profile.webp') ?>" 
                                         alt="Foto <?= $employee['name'] ?>" 
                                         class="img-fluid" 
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                
                                <h5 class="h5 fw-bold text-dark mb-1"><?= $employee['name'] ?></h5>
                                <p class="text-primary fw-bold small mb-2"><?= $employee['position'] ?></p>
                                
                                <hr class="w-50 mx-auto">
                                
                                <p class="small text-muted mb-1">
                                    <i class="fas fa-envelope me-1"></i> <?= $employee['contact'] ?>
                                </p>
                                <p class="small text-secondary mt-3">
                                    <?= substr($employee['bio'] ?? 'Dedikasi tinggi...', 0, 80) ?>...
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="lead text-muted">Data profil pegawai tidak ditemukan untuk kriteria ini.</p>
            </div>
        <?php endif; ?>

    </div>
    </div>

<?= $this->endSection() ?>