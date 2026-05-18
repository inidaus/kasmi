<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Daftar Kategori</strong>
        <a href="<?= site_url('kategori/create') ?>" class="btn btn-primary btn-sm">
            <i class="cil-plus"></i> Tambah
        </a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped datatable align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($data as $row) : ?>
                <tr>
                    <td><?= esc($row['nama']) ?></td>
                    <td><?= badge_jenis($row['jenis']) ?></td>
                    <td class="text-end">
                        <a href="<?= site_url('kategori/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">
                            <i class="cil-pencil"></i>
                        </a>
                        <a href="<?= site_url('kategori/delete/' . $row['id']) ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Hapus kategori ini?');">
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
