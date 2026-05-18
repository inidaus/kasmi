<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Daftar Tahun Ajaran</strong>
        <a href="<?= site_url('tahun-ajaran/create') ?>" class="btn btn-primary btn-sm">
            <i class="cil-plus"></i> Tambah
        </a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped datatable align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($data as $row) : ?>
                <tr>
                    <td><strong><?= esc($row['nama']) ?></strong></td>
                    <td><?= tanggal_id($row['tanggal_mulai']) ?></td>
                    <td><?= tanggal_id($row['tanggal_selesai']) ?></td>
                    <td>
                        <?php if ($row['status'] === 'aktif') : ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else : ?>
                            <span class="badge bg-secondary">Tidak Aktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <?php if ($row['status'] !== 'aktif') : ?>
                            <a href="<?= site_url('tahun-ajaran/aktifkan/' . $row['id']) ?>"
                               class="btn btn-sm btn-outline-success" title="Aktifkan">
                                <i class="cil-check"></i>
                            </a>
                        <?php endif; ?>
                        <a href="<?= site_url('tahun-ajaran/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">
                            <i class="cil-pencil"></i>
                        </a>
                        <a href="<?= site_url('tahun-ajaran/delete/' . $row['id']) ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Hapus tahun ajaran ini?');">
                            <i class="cil-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
