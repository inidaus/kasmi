<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $isEdit = ($mode ?? 'create') === 'edit'; ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white"><strong><?= $isEdit ? 'Edit' : 'Tambah' ?> Pengguna</strong></div>
    <div class="card-body">
        <form method="post" action="<?= $isEdit ? site_url('pengguna/update/' . $item['id']) : site_url('pengguna/store') ?>" autocomplete="off">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" required
                           pattern="[A-Za-z0-9_\-]{3,50}"
                           value="<?= esc(old('username', $item['username'] ?? '')) ?>"
                           <?= $isEdit ? 'readonly' : '' ?>>
                    <div class="form-text">Min 3 karakter, hanya huruf/angka/underscore.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" required
                           value="<?= esc(old('nama', $item['nama'] ?? '')) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= esc(old('email', $item['email'] ?? '')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <?php $rRole = old('role', $item['role'] ?? 'bendahara'); ?>
                        <option value="admin"     <?= $rRole === 'admin' ? 'selected' : '' ?>>Administrator</option>
                        <option value="bendahara" <?= $rRole === 'bendahara' ? 'selected' : '' ?>>Bendahara</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <?php $rStatus = old('status', $item['status'] ?? 'aktif'); ?>
                        <option value="aktif"    <?= $rStatus === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="nonaktif" <?= $rStatus === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">
                        Password <?= $isEdit ? '<span class="text-muted small">(kosongkan jika tidak diubah)</span>' : '<span class="text-danger">*</span>' ?>
                    </label>
                    <input type="password" name="password" class="form-control" minlength="6"
                           <?= $isEdit ? '' : 'required' ?>>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary"><i class="cil-save me-1"></i> Simpan</button>
                <a href="<?= site_url('pengguna') ?>" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
