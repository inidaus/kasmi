<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$action = $mode === 'edit' ? site_url('tahun-ajaran/update/' . $item['id']) : site_url('tahun-ajaran/store');
$nama   = old('nama', $item['nama'] ?? '');
$mulai  = old('tanggal_mulai', $item['tanggal_mulai'] ?? '');
$selesai= old('tanggal_selesai', $item['tanggal_selesai'] ?? '');
$status = old('status', $item['status'] ?? 'tidak');
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white"><strong><?= esc($title) ?></strong></div>
    <form method="post" action="<?= $action ?>">
        <?= csrf_field() ?>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama Tahun Ajaran <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" placeholder="contoh: 2025/2026"
                       value="<?= esc($nama) ?>" required>
                <div class="form-text">Format: <code>YYYY/YYYY</code> (mis. 2025/2026).</div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_mulai" class="form-control"
                           value="<?= esc($mulai) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_selesai" class="form-control"
                           value="<?= esc($selesai) ?>" required>
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="tidak" <?= $status === 'tidak' ? 'selected' : '' ?>>Tidak Aktif</option>
                    <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                </select>
                <div class="form-text">Hanya satu tahun ajaran yang dapat aktif.</div>
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-end gap-2">
            <a href="<?= site_url('tahun-ajaran') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="cil-save"></i> Simpan</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
