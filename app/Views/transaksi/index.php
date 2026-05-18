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
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Jenis</label>
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="masuk"  <?= ($filter['jenis'] ?? '') === 'masuk'  ? 'selected' : '' ?>>Pemasukan</option>
                    <option value="keluar" <?= ($filter['jenis'] ?? '') === 'keluar' ? 'selected' : '' ?>>Pengeluaran</option>
                </select>
            </div>
            <div class="col-6 col-md-1">
                <button class="btn btn-primary btn-sm w-100"><i class="cil-filter"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Daftar Transaksi</strong>
        <a href="<?= site_url('transaksi/create') ?>" class="btn btn-primary btn-sm">
            <i class="cil-plus"></i> Tambah Transaksi
        </a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped datatable align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Tahun Ajaran</th>
                    <th class="text-end col-nominal">Nominal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($data as $row) : ?>
                <tr>
                    <td><?= tanggal_id($row['tanggal']) ?></td>
                    <td><?= badge_jenis($row['jenis']) ?></td>
                    <td><?= esc($row['kategori_nama']) ?></td>
                    <td><?= esc($row['keterangan']) ?></td>
                    <td><span class="badge bg-info-subtle text-info"><?= esc($row['tahun_ajaran_nama']) ?></span></td>
                    <td class="text-end <?= $row['jenis'] === 'masuk' ? 'nominal-masuk' : 'nominal-keluar' ?>">
                        <?= rupiah($row['nominal']) ?>
                    </td>
                    <td class="text-end">
                        <?php if (is_admin()) : ?>
                        <a href="<?= site_url('transaksi/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">
                            <i class="cil-pencil"></i>
                        </a>
                        <a href="<?= site_url('transaksi/delete/' . $row['id']) ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Hapus transaksi ini?');">
                            <i class="cil-trash"></i>
                        </a>
                        <?php else : ?>
                            <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
