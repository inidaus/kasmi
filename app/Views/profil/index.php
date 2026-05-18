<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-4">
                <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-3"
                     style="width:96px;height:96px;font-size:2.25rem;font-weight:700;letter-spacing:1px;">
                    <?= esc(initial_avatar($item['nama'])) ?>
                </div>
                <h5 class="mb-1"><?= esc($item['nama']) ?></h5>
                <div class="text-muted small mb-2">@<?= esc($item['username']) ?></div>
                <span class="badge <?= $item['role'] === 'admin' ? 'bg-primary' : 'bg-success' ?>">
                    <?= esc(label_role($item['role'])) ?>
                </span>
                <hr class="my-3">
                <div class="text-start small">
                    <div class="mb-2"><i class="cil-envelope-closed me-2 text-muted"></i><?= esc($item['email'] ?: '—') ?></div>
                    <div class="mb-2"><i class="cil-clock me-2 text-muted"></i>
                        Login terakhir: <?= $item['last_login_at'] ? tanggal_id($item['last_login_at'], true) : '—' ?>
                    </div>
                    <div><i class="cil-check-circle me-2 text-muted"></i>
                        Status: <strong class="<?= $item['status'] === 'aktif' ? 'text-success' : 'text-danger' ?>"><?= esc(ucfirst($item['status'])) ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white"><strong>Informasi Akun</strong></div>
            <div class="card-body">
                <form method="post" action="<?= site_url('profil/update') ?>">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="<?= esc($item['username']) ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="<?= esc(label_role($item['role'])) ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required
                                   value="<?= esc(old('nama', $item['nama'])) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= esc(old('email', $item['email'])) ?>">
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button class="btn btn-primary"><i class="cil-save me-1"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><strong>Ubah Password</strong></div>
            <div class="card-body">
                <form method="post" action="<?= site_url('profil/ubah-password') ?>">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Password Lama</label>
                            <input type="password" name="password_lama" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password_baru" class="form-control" minlength="6" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Ulangi Password Baru</label>
                            <input type="password" name="password_ulang" class="form-control" minlength="6" required>
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button class="btn btn-warning"><i class="cil-lock-locked me-1"></i> Ubah Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
