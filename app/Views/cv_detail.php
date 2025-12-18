// app/Views/cv_detail.php (atau news_detail.php)

<?= $this->extend('layout/page_layout') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold text-primary mb-4"><?= $news['title'] ?></h1>
            
            <?php if (!empty($news['image'])) : ?>
                <img src="<?= base_url($news['image']) ?>" alt="<?= $news['title'] ?>" class="img-fluid rounded mb-4 shadow-sm">
            <?php endif; ?>
            
            <p class="text-muted small">Dipublikasikan pada: <?= date('d F Y', strtotime($news['created_at'])) ?></p>
            
            <div class="content-body lead">
                <?= nl2br($news['content']) ?>
            </div>
            
            <a href="<?= base_url('about') ?>" class="btn btn-outline-secondary mt-5"><i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Riwayat</a>

        </div>
    </div>
</div>

<?= $this->endSection() ?>