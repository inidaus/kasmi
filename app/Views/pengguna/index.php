<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Daftar Pengguna</strong>
        <a href="<?= site_url('pengguna/create') ?>" class="btn btn-primary btn-sm">
            <i class="cil-plus"></i> Tambah Pengguna
        </a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped datatable align-middle">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Login Terakhir</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($data as $row) : ?>
                <tr>
                    <td>@<?= esc($row['username']) ?></td>
                    <td>
                        <span class="d-inline-flex align-items-center gap-2">
                            <span class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center"
                                  style="width:32px;height:32px;font-weight:700;font-size:.85rem;">
                                <?= esc(initial_avatar($row['nama'])) ?>
                            </span>
                            <?= esc($row['nama']) ?>
                        </span>
                    </td>
                    <td><?= esc($row['email'] ?: '—') ?></td>
                    <td>
                        <span class="badge <?= $row['role'] === 'admin' ? 'bg-primary' : 'bg-success' ?>">
                            <?= esc(label_role($row['role'])) ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge <?= $row['status'] === 'aktif' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
                            <?= esc(ucfirst($row['status'])) ?>
                        </span>
                    </td>
                    <td><?= $row['last_login_at'] ? tanggal_id($row['last_login_at'], true) : '—' ?></td>
                    <td class="text-end">
                        <a href="<?= site_url('pengguna/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">
                            <i class="cil-pencil"></i>
                        </a>
                        <a href="<?= site_url('pengguna/delete/' . $row['id']) ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Hapus pengguna <?= esc($row['username']) ?>?');">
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
