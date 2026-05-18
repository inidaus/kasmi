<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$action = $mode === 'edit' ? site_url('kategori/update/' . $item['id']) : site_url('kategori/store');
$nama   = old('nama', $item['nama'] ?? '');
$jenis  = old('jenis', $item['jenis'] ?? 'masuk');
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white"><strong><?= esc($title) ?></strong></div>
    <form method="post" action="<?= $action ?>">
        <?= csrf_field() ?>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" value="<?= esc($nama) ?>" required maxlength="100">
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis <span class="text-danger">*</span></label>
                <select name="jenis" class="form-select" required>
                    <option value="masuk"  <?= $jenis === 'masuk'  ? 'selected' : '' ?>>Pemasukan</option>
                    <option value="keluar" <?= $jenis === 'keluar' ? 'selected' : '' ?>>Pengeluaran</option>
                </select>
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-end gap-2">
            <a href="<?= site_url('kategori') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="cil-save"></i> Simpan</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
