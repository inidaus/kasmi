<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $me = current_user(); ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-0">Selamat Datang, <?= esc($me['nama'] ?? 'Pengguna') ?></h4>
        <div class="text-muted small">Login sebagai <strong><?= esc(label_role($me['role'] ?? '')) ?></strong> &middot; <?= tanggal_id(date('Y-m-d')) ?></div>
    </div>
    <a href="<?= site_url('transaksi/create') ?>" class="btn btn-primary">
        <i class="cil-plus"></i> Transaksi Baru
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card stat-card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-primary-subtle text-primary">
                    <img src="<?= base_url('assets/img/wallet.svg') ?>" width="48">
</div>
                <div>
                    <div class="label">Saldo Saat Ini</div>
                    <div class="value text-primary"><?= rupiah($saldo) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card stat-card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-success-subtle text-success">
                    <img src="<?= base_url('assets/img/terima.svg') ?>" width="48">
                </div>
                <div>
                    <div class="label">Pemasukan Bulan Ini</div>
                    <div class="value text-success"><?= rupiah($totalMasukBulan) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card stat-card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-danger-subtle text-danger">
                    <img src="<?= base_url('assets/img/keluar.svg') ?>" width="48">
                </div>
                <div>
                    <div class="label">Pengeluaran Bulan Ini</div>
                    <div class="value text-danger"><?= rupiah($totalKeluarBulan) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card stat-card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-info-subtle text-info">
                    <img src="<?= base_url('assets/img/check.svg') ?>" width="48">
                </div>
                <div>
                    <div class="label">Tahun Ajaran Aktif</div>
                    <div class="value text-info"><?= esc($tahunAktif['nama'] ?? '-') ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-xl-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <strong>Pemasukan & Pengeluaran Bulan Ini</strong>
                <span class="text-muted small"><?= esc($chartBulan['periode']) ?></span>
            </div>
            <div class="card-body"><canvas id="chartBulan" height="140"></canvas></div>
        </div>
    </div>
    <div class="col-12 col-xl-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <strong>Pemasukan & Pengeluaran Tahun Ajaran</strong>
                <span class="text-muted small"><?= esc($chartTA['nama'] ?? '-') ?></span>
            </div>
            <div class="card-body">
                <?php if (! empty($chartTA['labels'])) : ?>
                    <canvas id="chartTA" height="140"></canvas>
                <?php else : ?>
                    <div class="text-muted text-center py-4">Belum ada tahun ajaran aktif.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white"><strong>Ringkasan Tahun Ajaran Aktif</strong></div>
            <div class="card-body">
                <?php if ($tahunAktif) : ?>
                    <p class="mb-2">Periode: <strong><?= tanggal_id($tahunAktif['tanggal_mulai']) ?></strong>
                        s/d <strong><?= tanggal_id($tahunAktif['tanggal_selesai']) ?></strong></p>
                    <table class="table table-borderless mb-0">
                        <tr><td>Total Pemasukan</td><td class="text-end nominal-masuk"><?= rupiah($totalMasukTA) ?></td></tr>
                        <tr><td>Total Pengeluaran</td><td class="text-end nominal-keluar"><?= rupiah($totalKeluarTA) ?></td></tr>
                        <tr class="border-top"><td><strong>Saldo Tahun Ajaran</strong></td>
                            <td class="text-end"><strong><?= rupiah($totalMasukTA - $totalKeluarTA) ?></strong></td></tr>
                    </table>
                <?php else : ?>
                    <div class="text-muted">Belum ada tahun ajaran yang aktif.
                        <a href="<?= site_url('tahun-ajaran') ?>">Atur sekarang</a>.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Transaksi Terbaru</strong>
                <a href="<?= site_url('transaksi') ?>" class="small">Lihat semua &raquo;</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Tanggal</th><th>Keterangan</th><th>Jenis</th><th class="text-end">Nominal</th></tr></thead>
                    <tbody>
                    <?php if (empty($transaksiTerbaru)) : ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
                    <?php else : foreach ($transaksiTerbaru as $t) : ?>
                        <tr>
                            <td><?= tanggal_id($t['tanggal']) ?></td>
                            <td><?= esc($t['keterangan'] ?: $t['kategori_nama']) ?></td>
                            <td><?= badge_jenis($t['jenis']) ?></td>
                            <td class="text-end <?= $t['jenis'] === 'masuk' ? 'nominal-masuk' : 'nominal-keluar' ?>">
                                <?= rupiah($t['nominal']) ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const fmtRupiah = (v) => 'Rp ' + (Number(v) || 0).toLocaleString('id-ID');
    const baseOpts = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'bottom' },
            tooltip: { callbacks: { label: (c) => c.dataset.label + ': ' + fmtRupiah(c.parsed.y) } }
        },
        scales: {
            y: { beginAtZero: true, ticks: { callback: (v) => 'Rp ' + Number(v).toLocaleString('id-ID') } }
        }
    };

    const dataBulan = <?= json_encode($chartBulan) ?>;
    new Chart(document.getElementById('chartBulan'), {
        type: 'bar',
        data: {
            labels: dataBulan.labels,
            datasets: [
                { label: 'Pemasukan',   data: dataBulan.masuk,  backgroundColor: 'rgba(25,135,84,0.7)',  borderColor: '#198754', borderWidth: 1 },
                { label: 'Pengeluaran', data: dataBulan.keluar, backgroundColor: 'rgba(220,53,69,0.7)', borderColor: '#dc3545', borderWidth: 1 }
            ]
        },
        options: baseOpts
    });

    const dataTA = <?= json_encode($chartTA) ?>;
    const elTA = document.getElementById('chartTA');
    if (elTA && dataTA.labels && dataTA.labels.length) {
        new Chart(elTA, {
            type: 'line',
            data: {
                labels: dataTA.labels,
                datasets: [
                    { label: 'Pemasukan',   data: dataTA.masuk,  borderColor: '#198754', backgroundColor: 'rgba(25,135,84,0.15)', tension: 0.3, fill: true },
                    { label: 'Pengeluaran', data: dataTA.keluar, borderColor: '#dc3545', backgroundColor: 'rgba(220,53,69,0.15)', tension: 0.3, fill: true }
                ]
            },
            options: baseOpts
        });
    }
})();
</script>
<?= $this->endSection() ?>
