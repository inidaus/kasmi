<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small mb-1">Tanggal dari</label>
                <input type="date" name="tanggal_dari" class="form-control form-control-sm"
                       value="<?= esc($filter['tanggal_dari'] ?? '') ?>">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small mb-1">Tanggal sampai</label>
                <input type="date" name="tanggal_sampai" class="form-control form-control-sm"
                       value="<?= esc($filter['tanggal_sampai'] ?? '') ?>">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small mb-1">Tahun Ajaran</label>
                <select name="tahun_ajaran_id" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <?php foreach ($tahunAjaran as $ta) : ?>
                        <option value="<?= $ta['id'] ?>"
                            <?= (string)($filter['tahun_ajaran_id'] ?? '') === (string)$ta['id'] ? 'selected' : '' ?>>
                            <?= esc($ta['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button class="btn btn-primary btn-sm flex-fill"><i class="cil-filter"></i> Tampilkan</button>
                <a href="<?= site_url('buku-kas') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Saldo Awal</div>
            <div class="fs-4 fw-bold"><?= rupiah($saldoAwal) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total Pemasukan</div>
            <div class="fs-4 fw-bold text-success"><?= rupiah($totalMasuk) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total Pengeluaran</div>
            <div class="fs-4 fw-bold text-danger"><?= rupiah($totalKeluar) ?></div>
        </div></div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Saldo Akhir</div>
            <div class="fs-4 fw-bold text-primary"><?= rupiah($saldoAkhir) ?></div>
        </div></div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white"><strong>Buku Kas (Saldo Berjalan)</strong></div>
    <div class="card-body table-responsive">
        <table id="buku-kas-table" class="table table-striped table-sm align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th class="text-end">Debit (Masuk)</th>
                    <th class="text-end">Kredit (Keluar)</th>
                    <th class="text-end">Saldo</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)) : ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada transaksi pada periode ini.</td></tr>
                <?php else : foreach ($rows as $row) : ?>
                    <tr>
                        <td data-order="<?= esc($row['tanggal']) ?>"><?= tanggal_id($row['tanggal']) ?></td>
                        <td>
                            <?= esc($row['keterangan'] ?: $row['kategori_nama']) ?>
                            <small class="text-muted d-block"><?= esc($row['kategori_nama']) ?></small>
                        </td>
                        <td class="text-end nominal-masuk"  data-order="<?= (float) $row['debit']  ?>"><?= $row['debit']  > 0 ? rupiah($row['debit'])  : '-' ?></td>
                        <td class="text-end nominal-keluar" data-order="<?= (float) $row['kredit'] ?>"><?= $row['kredit'] > 0 ? rupiah($row['kredit']) : '-' ?></td>
                        <td class="text-end fw-semibold"    data-order="<?= (float) $row['saldo']  ?>"><?= rupiah($row['saldo']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
        <div class="d-flex flex-wrap justify-content-between gap-2 px-2 small text-muted">
            <div>Saldo Awal: <strong><?= rupiah($saldoAwal) ?></strong></div>
            <div>Total Pemasukan: <strong class="text-success"><?= rupiah($totalMasuk) ?></strong></div>
            <div>Total Pengeluaran: <strong class="text-danger"><?= rupiah($totalKeluar) ?></strong></div>
            <div>Saldo Akhir: <strong class="text-primary"><?= rupiah($saldoAkhir) ?></strong></div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(function () {
    // DataTables khusus buku kas: pagination aktif, sortir kolom dimatikan agar saldo berjalan tetap konsisten.
    $('#buku-kas-table').DataTable({
        responsive: true,
        ordering: false,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
        language: {
            search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data', zeroRecords: 'Data tidak ditemukan',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });
});
</script>
<?= $this->endSection() ?>
