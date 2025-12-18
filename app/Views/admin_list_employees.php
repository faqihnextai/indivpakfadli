<?= $this->extend('layout/admin/admin_layout') ?>

<?= $this->section('content') ?>

<h3 class="mb-4 text-primary">Daftar Biodata Pegawai</h3>
<a href="<?= base_url('admin/employee/new') ?>" class="btn btn-success mb-3">
    <i class="fas fa-plus me-1"></i> Tambah Pegawai Baru
</a>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<form action="<?= base_url('admin/employee') ?>" method="get" class="mb-4 p-3 border rounded bg-light">
    <div class="row g-3 align-items-end">
        
        <div class="col-md-5 col-lg-4">
            <label for="position" class="form-label fw-bold small text-muted">Filter Jabatan:</label>
            <select name="position" id="position" class="form-select form-select-sm">
                <option value="all">-- Semua Jabatan --</option>
                <?php 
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

        <div class="col-md-5 col-lg-4">
            <label for="sort" class="form-label fw-bold small text-muted">Urutkan Berdasarkan:</label>
            <select name="sort" id="sort" class="form-select form-select-sm">
                <option value="name_asc" <?= (isset($active_sort) && $active_sort === 'name_asc') ? 'selected' : '' ?>>Nama (A-Z)</option>
                <option value="name_desc" <?= (isset($active_sort) && $active_sort === 'name_desc') ? 'selected' : '' ?>>Nama (Z-A)</option>
                <option value="position_asc" <?= (isset($active_sort) && $active_sort === 'position_asc') ? 'selected' : '' ?>>Jabatan (A-Z)</option>
                <option value="position_desc" <?= (isset($active_sort) && $active_sort === 'position_desc') ? 'selected' : '' ?>>Jabatan (Z-A)</option>
            </select>
        </div>
        
        <div class="col-md-2 col-lg-4">
            <button type="submit" class="btn btn-primary btn-sm w-100">
                <i class="fas fa-filter me-1"></i> Terapkan
            </button>
        </div>
    </div>
</form>
<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>#</th>
    <th>Nama</th>
    <th>Jabatan</th>
    <th>Kontak</th>
    <th>Foto</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php 
// Cek apakah variabel $employees ada dan tidak kosong
if (!empty($employees) && is_array($employees)) :
    foreach($employees as $employee): ?>
    <tr>
        <td><?= $employee['id'] ?></td>
        <td>
            <strong><?= $employee['name'] ?></strong>
        </td>
        <td><?= $employee['position'] ?></td>
        <td><?= $employee['contact'] ?></td>
        <td>
            <?php if (!empty($employee['photo_url'])): ?>
                <img src="<?= base_url($employee['photo_url']) ?>" alt="Foto" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
            <?php else: ?>
                <span class="text-muted small">Tidak ada</span>
            <?php endif; ?>
        </td>
        <td>
            <a href="<?= base_url('admin/employee/'.$employee['id'].'/edit') ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
            <a href="#" data-href="<?= base_url('admin/employee/'.$employee['id'].'/delete') ?>" onclick="confirmToDelete(this)" class="btn btn-sm btn-outline-danger">Hapus</a>
        </td>
    </tr>
    <?php endforeach ?>
<?php else: ?>
    <tr>
        <td colspan="6" class="text-center text-muted py-4">Data pegawai tidak ditemukan.</td>
    </tr>
<?php endif; ?>
</tbody>
</table>

<div id="confirm-dialog" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <h2 class="h2">Yakin menghapus?</h2>
          <p>Data biodata ini akan dihapus dan hilang selamanya.</p>
        </div>
        <div class="modal-footer">
          <a href="#" role="button" id="delete-button" class="btn btn-danger">Hapus</a>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </div>
</div>

<script>
// Fungsi confirmToDelete harus ada di file ini atau di layout/admin/admin_layout
// Asumsi Anda menggunakan jQuery dan Bootstrap
function confirmToDelete(el){
    // Set href di tombol delete
    $("#delete-button").attr("href", el.dataset.href);
    // Tampilkan modal (asumsi Bootstrap modal)
    $("#confirm-dialog").modal('show');
}

// Catatan: Pastikan skrip jQuery dan Bootstrap JS di-load di admin_layout.
</script>

<?= $this->endSection() ?>