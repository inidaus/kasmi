<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$action = $mode === 'edit' ? site_url('transaksi/update/' . $item['id']) : site_url('transaksi/store');
$tanggal = old('tanggal', isset($item['tanggal']) ? substr($item['tanggal'], 0, 10) : date('Y-m-d'));
$jenis   = old('jenis', $item['jenis'] ?? 'masuk');
$nominal = old('nominal', $item['nominal'] ?? '');
$kategoriId = old('kategori_id', $item['kategori_id'] ?? '');
$keterangan = old('keterangan', $item['keterangan'] ?? '');
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white"><strong><?= esc($title) ?></strong></div>
    <form method="post" action="<?= $action ?>">
        <?= csrf_field() ?>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control" value="<?= esc($tanggal) ?>" required>
                    <div class="form-text">Tahun ajaran akan dideteksi otomatis dari tanggal ini.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Transaksi <span class="text-danger">*</span></label>
                    <select name="jenis" id="jenis" class="form-select" required>
                        <option value="masuk"  <?= $jenis === 'masuk'  ? 'selected' : '' ?>>Pemasukan</option>
                        <option value="keluar" <?= $jenis === 'keluar' ? 'selected' : '' ?>>Pengeluaran</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori_id" id="kategori_id" class="form-select" required>
                        <option value="">-- Pilih kategori --</option>
                        <?php foreach ($kategori as $k) : ?>
                            <option value="<?= $k['id'] ?>" data-jenis="<?= esc($k['jenis']) ?>"
                                <?= (string)$kategoriId === (string)$k['id'] ? 'selected' : '' ?>>
                                <?= esc($k['nama']) ?> (<?= $k['jenis'] === 'masuk' ? 'Pemasukan' : 'Pengeluaran' ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                    <input type="text" name="nominal" id="nominal" class="form-control" inputmode="numeric"
                           placeholder="contoh: 100.000" value="<?= esc($nominal) ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3"
                              placeholder="Catatan opsional..."><?= esc($keterangan) ?></textarea>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-end gap-2">
            <a href="<?= site_url('transaksi') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="cil-save"></i> Simpan</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(function () {
    // Filter kategori berdasarkan jenis transaksi terpilih.
    const jenis = document.getElementById('jenis');
    const kategori = document.getElementById('kategori_id');
    function filterKategori() {
        const j = jenis.value;
        Array.from(kategori.options).forEach(o => {
            if (!o.value) { o.hidden = false; return; }
            o.hidden = (o.dataset.jenis !== j);
        });
        if (kategori.selectedOptions[0] && kategori.selectedOptions[0].hidden) {
            kategori.value = '';
        }
    }
    jenis.addEventListener('change', filterKategori);
    filterKategori();

    // Format Rupiah pada input nominal.
    const nominal = document.getElementById('nominal');
    function formatRp(v) {
        v = String(v).replace(/[^0-9]/g, '');
        return v.replace(/\B(?=([0-9]{3})+(?![0-9]))/g, '.');
    }
    nominal.value = formatRp(nominal.value);
    nominal.addEventListener('input', () => { nominal.value = formatRp(nominal.value); });
})();
</script>
<?= $this->endSection() ?>
