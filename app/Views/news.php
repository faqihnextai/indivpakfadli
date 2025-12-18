<?= $this->extend('layout/post_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <h2 class="display-5 fw-bold text-center text-primary mb-5">Riwayat & Pencapaian Penting CV Sumber Jaya</h2>
    
    <?php if (empty($newses)): ?>
        <p class="text-center lead text-muted">Belum ada riwayat atau pencapaian yang diterbitkan saat ini.</p>
    <?php else: ?>
        <?php foreach ($newses as $cv_item) : ?>
            <div class="row align-items-center mb-4 pb-3 border-bottom">
                
                <div class="col-md-9">
                    <h4 class="h4 mb-1">
                        <a href="/about/<?= $cv_item['slug'] ?>" class="text-dark text-decoration-none">
                            <?= $cv_item['title'] ?>
                        </a>
                    </h4>
                    <p class="text-muted small mb-2">Dipublikasikan pada: <?= date('d F Y', strtotime($cv_item['created_at'] ?? date('Y-m-d'))) ?></p>
                    <p class="text-secondary">
                        <?= substr($cv_item['content'], 0, 200) ?>... 
                        <a href="/about/<?= $cv_item['slug'] ?>" class="text-primary fw-bold text-decoration-none">Baca Selengkapnya</a>
                    </p>
                </div>
                
                <div class="col-md-3 text-md-end text-center">
                    <span class="h1 fw-bolder text-primary"><?= substr($cv_item['slug'], 0, 4) ?></span>
                </div>
            </div>
        <?php endforeach ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>