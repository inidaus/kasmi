<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm border-0 mb-3 no-print">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label class="form-label small mb-1">Bulan</label>
                <select name="bulan" class="form-select form-select-sm">
                    <?php for ($b = 1; $b <= 12; $b++) : ?>
                        <option value="<?= $b ?>" <?= $bulan === $b ? 'selected' : '' ?>><?= nama_bulan($b) ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small mb-1">Tahun</label>
                <input type="number" name="tahun" class="form-control form-control-sm" min="2000" max="2100"
                       value="<?= esc($tahun) ?>">
            </div>
            <div class="col-6 col-md-2">
                <button class="btn btn-primary btn-sm w-100"><i class="cil-filter"></i> Tampilkan</button>
            </div>
            <div class="col-6 col-md-2">
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="window.print()">
                    <i class="cil-print"></i> Cetak F4
                </button>
            </div>
            <div class="col-6 col-md-2">
                <a class="btn btn-success btn-sm w-100"
                   href="<?= site_url('laporan/bulanan/export') . '?' . http_build_query(['bulan' => $bulan, 'tahun' => $tahun]) ?>">
                    <i class="cil-cloud-download"></i> Export Excel
                </a>
            </div>
        </form>
    </div>
</div>

<?= view('laporan/_print_header', [
    'judul'   => 'Laporan Bulanan',
    'periode' => nama_bulan($bulan) . ' ' . $tahun,
]) ?>

<div class="row row-summary g-3 mb-3">
    <div class="col-12 col-sm-6 col-md-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
        <div class="text-muted small">Saldo Awal</div>
        <div class="fs-5 fw-bold"><?= rupiah($saldoAwal) ?></div>
    </div></div></div>
    <div class="col-12 col-sm-6 col-md-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
        <div class="text-muted small">Pemasukan</div>
        <div class="fs-5 fw-bold text-success"><?= rupiah($totalMasuk) ?></div>
    </div></div></div>
    <div class="col-12 col-sm-6 col-md-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
        <div class="text-muted small">Pengeluaran</div>
        <div class="fs-5 fw-bold text-danger"><?= rupiah($totalKeluar) ?></div>
    </div></div></div>
    <div class="col-12 col-sm-6 col-md-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
        <div class="text-muted small">Saldo Akhir</div>
        <div class="fs-5 fw-bold text-primary"><?= rupiah($saldoAkhir) ?></div>
    </div></div></div>
</div>

<div class="row g-3 mb-3 no-print">
    <div class="col-12 col-lg-6">
        <?= view('laporan/_kategori_detail', ['jenis' => 'masuk',  'rekap' => $rekapMasuk,  'detail' => $detailMasuk,  'idPrefix' => 'pemasukan-bln']) ?>
    </div>
    <div class="col-12 col-lg-6">
        <?= view('laporan/_kategori_detail', ['jenis' => 'keluar', 'rekap' => $rekapKeluar, 'detail' => $detailKeluar, 'idPrefix' => 'pengeluaran-bln']) ?>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white"><strong>Detail Transaksi <?= nama_bulan($bulan) . ' ' . $tahun ?></strong></div>
    <div class="card-body table-responsive">
        <table class="table table-sm table-striped align-middle">
            <thead><tr>
                <th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Keterangan</th><th class="text-end">Nominal</th>
            </tr></thead>
            <tbody>
            <?php if (empty($rows)) : ?>
                <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada transaksi.</td></tr>
            <?php else : foreach ($rows as $r) : ?>
                <tr>
                    <td><?= tanggal_id($r['tanggal']) ?></td>
                    <td><?= badge_jenis($r['jenis']) ?></td>
                    <td><?= esc($r['kategori_nama']) ?></td>
                    <td><?= esc($r['keterangan']) ?></td>
                    <td class="text-end <?= $r['jenis'] === 'masuk' ? 'nominal-masuk' : 'nominal-keluar' ?>">
                        <?= rupiah($r['nominal']) ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= view('laporan/_print_footer') ?>

<?= $this->endSection() ?>
