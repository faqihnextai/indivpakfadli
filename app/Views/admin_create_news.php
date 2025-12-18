<?= $this->extend('layout/admin/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h3 class="mb-4 text-primary">Input Riwayat & Pencapaian CV Sumber Jaya</h3>

    <form action="" method="post" enctype="multipart/form-data" id="text-editor">
        
        <div class="form-group mb-3">
            <label for="title" class="form-label fw-bold">Judul Pencapaian/Riwayat</label>
            <input type="text" name="title" id="title" class="form-control" placeholder="Contoh: 2024 - Ekspansi Jaringan Distribusi" required>
        </div>
        
        <div class="form-group mb-3">
            <label for="image" class="form-label fw-bold">Gambar Pendukung (Opsional)</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            <small class="form-text text-muted">Maksimal ukuran file 2MB. Format: JPG, PNG, WEBP.</small>
        </div>

        <div class="form-group mb-4">
            <label for="content" class="form-label fw-bold">Deskripsi Detail (Isi Riwayat)</label>
            <textarea name="content" id="content" class="form-control" cols="30" rows="10" placeholder="Jelaskan secara rinci pencapaian ini, termasuk dampak dan tanggal kejadian."></textarea>
        </div>

        <div class="form-group">
            <button type="submit" name="status" value="published" class="btn btn-primary me-2">
                <i class="fas fa-archive me-1"></i> Arsipkan (Publikasikan)
            </button>
            <button type="submit" name="status" value="draft" class="btn btn-secondary">
                <i class="fas fa-save me-1"></i> Simpan Draf
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>