<?= $this->extend('layout/admin/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h3 class="mb-4 text-primary">Edit Biodata Pegawai: <?= $employee['name'] ?></h3>

    <?php if (isset($validation)): ?>
        <div class="alert alert-danger">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $employee['id'] ?>">

        <div class="form-group mb-3">
            <label for="name" class="form-label fw-bold">Nama Lengkap</label>
            <input type="text" name="name" id="name" class="form-control" value="<?= old('name', $employee['name']) ?>" required>
        </div>
        
        <div class="form-group mb-3">
            <label for="position" class="form-label fw-bold">Jabatan</label>
            <input type="text" name="position" id="position" class="form-control" value="<?= old('position', $employee['position']) ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="contact" class="form-label fw-bold">Kontak (Email)</label>
            <input type="email" name="contact" id="contact" class="form-control" value="<?= old('contact', $employee['contact']) ?>" required>
        </div>
        
        <div class="form-group mb-3">
            <label for="photo" class="form-label fw-bold">Foto Profil (Biarkan kosong jika tidak ingin mengubah)</label>
            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
            <small class="form-text text-muted">Foto saat ini: 
                <?php if (!empty($employee['photo_url'])): ?>
                    <a href="<?= base_url($employee['photo_url']) ?>" target="_blank">Lihat</a>
                <?php else: ?>
                    Belum ada foto
                <?php endif; ?>
            . Maksimal 2MB.</small>
        </div>

        <div class="form-group mb-4">
            <label for="bio" class="form-label fw-bold">Biografi Singkat</label>
            <textarea name="bio" id="bio" class="form-control" cols="30" rows="5"><?= old('bio', $employee['bio']) ?></textarea>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i> Perbarui Biodata
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>