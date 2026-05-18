<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm border-0 mb-3 no-print">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small mb-1">Tahun Ajaran</label>
                <select name="tahun_ajaran_id" class="form-select form-select-sm">
                    <?php foreach ($tahunAjaran as $t) : ?>
                        <option value="<?= $t['id'] ?>"
                            <?= ($ta && (int) $ta['id'] === (int) $t['id']) ? 'selected' : '' ?>>
                            <?= esc($t['nama']) ?><?= $t['status'] === 'aktif' ? ' (aktif)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <button class="btn btn-primary btn-sm w-100"><i class="cil-filter"></i> Tampilkan</button>
            </div>
            <?php if ($ta) : ?>
            <div class="col-6 col-md-2">
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="window.print()">
                    <i class="cil-print"></i> Cetak F4
                </button>
            </div>
            <div class="col-6 col-md-2">
                <a class="btn btn-success btn-sm w-100"
                   href="<?= site_url('laporan/tahunan/export') . '?' . http_build_query(['tahun_ajaran_id' => $ta['id']]) ?>">
                    <i class="cil-cloud-download"></i> Export Excel
                </a>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if (! $ta) : ?>
    <div class="alert alert-warning">Pilih tahun ajaran untuk menampilkan rekap.</div>
<?php else : ?>
    <?= view('laporan/_print_header', [
        'judul'   => 'Rekap Tahunan',
        'periode' => 'Tahun Ajaran ' . $ta['nama'] . ' (' . tanggal_id($ta['tanggal_mulai']) . ' s/d ' . tanggal_id($ta['tanggal_selesai']) . ')',
    ]) ?>
    <div class="card border-0 shadow-sm mb-3 no-print">
        <div class="card-body">
            <h5 class="mb-1">Tahun Ajaran <?= esc($ta['nama']) ?></h5>
            <div class="text-muted">
                Periode: <?= tanggal_id($ta['tanggal_mulai']) ?> s/d <?= tanggal_id($ta['tanggal_selesai']) ?>
            </div>
        </div>
    </div>

    <div class="row row-summary g-3 mb-3">
        <div class="col-12 col-sm-6 col-md-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Saldo Awal</div>
            <div class="fs-5 fw-bold"><?= rupiah($saldoAwal) ?></div>
        </div></div></div>
        <div class="col-12 col-sm-6 col-md-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total Pemasukan</div>
            <div class="fs-5 fw-bold text-success"><?= rupiah($totalMasuk) ?></div>
        </div></div></div>
        <div class="col-12 col-sm-6 col-md-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total Pengeluaran</div>
            <div class="fs-5 fw-bold text-danger"><?= rupiah($totalKeluar) ?></div>
        </div></div></div>
        <div class="col-12 col-sm-6 col-md-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Saldo Akhir</div>
            <div class="fs-5 fw-bold text-primary"><?= rupiah($saldoAkhir) ?></div>
        </div></div></div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white"><strong>Rekap per Bulan (Juli - Juni) &middot; <?= esc($ta['nama']) ?></strong></div>
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle">
                <thead><tr>
                    <th>Bulan</th>
                    <th class="text-end">Pemasukan</th>
                    <th class="text-end">Pengeluaran</th>
                    <th class="text-end">Selisih</th>
                </tr></thead>
                <tbody>
                <?php $sumM = 0; $sumK = 0; foreach ($perBulan as $row) :
                    $m = (float) $row['masuk']; $k = (float) $row['keluar']; $sumM += $m; $sumK += $k; ?>
                    <tr>
                        <td><?= nama_bulan($row['bulan']) . ' ' . $row['tahun'] ?></td>
                        <td class="text-end nominal-masuk"><?= rupiah($m) ?></td>
                        <td class="text-end nominal-keluar"><?= rupiah($k) ?></td>
                        <td class="text-end fw-semibold <?= ($m - $k) >= 0 ? 'text-success' : 'text-danger' ?>">
                            <?= rupiah($m - $k) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th>Total</th>
                        <th class="text-end nominal-masuk"><?= rupiah($sumM) ?></th>
                        <th class="text-end nominal-keluar"><?= rupiah($sumK) ?></th>
                        <th class="text-end"><?= rupiah($sumM - $sumK) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <?= view('laporan/_print_footer') ?>
<?php endif; ?>

<?= $this->endSection() ?>
