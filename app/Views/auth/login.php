<?php
/** @var string $title */
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= esc($title ?? 'Login') ?> &middot; KAS-MIWH</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon.ico') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.0.2/dist/css/coreui.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@coreui/icons@3.0.1/css/all.min.css">
    <script>
        (function () {
            var stored = localStorage.getItem('kasmi-theme') || 'auto';
            var resolved = stored === 'auto'
                ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                : stored;
            document.documentElement.setAttribute('data-coreui-theme', resolved);
        })();
    </script>
    <style>
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #0a5d2e 0%, #198754 50%, #20c997 100%);
            padding: 1rem;
        }
        [data-coreui-theme="dark"] body {
            background: linear-gradient(135deg, #062b16 0%, #0a5d2e 50%, #145c3a 100%);
        }
        .login-card {
            max-width: 420px; width: 100%; border-radius: 1rem; overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }
        .login-brand { padding: 2rem 1.5rem 1rem; text-align: center; }
        .login-brand img { width: 80px; height: 80px; object-fit: contain; }
        .login-brand h5 { margin-top: .75rem; margin-bottom: 0; font-weight: 700; letter-spacing: .5px; }
        .login-brand .subtitle { font-size: .85rem; color: #6c757d; }
        .login-body { padding: 1rem 1.5rem 2rem; }
        .form-floating > label { color: #6c757d; }
    </style>
</head>
<body>
<div class="card border-0 login-card bg-body">
    <div class="login-brand">
        <img src="<?= base_url('assets/img/logomi.png') ?>" alt="MI Wachid Hasjim">
        <h5>KAS-MIWH</h5>
        <div class="subtitle">Manajemen KAS MI Wachid Hasjim Sedati</div>
    </div>
    <div class="login-body">
        <h6 class="mb-3 text-center">Silakan login untuk melanjutkan</h6>
        <?php if (session('error')) : ?>
            <div class="alert alert-danger py-2 small mb-3"><i class="cil-warning me-1"></i><?= esc(session('error')) ?></div>
        <?php endif; ?>
        <form method="post" action="<?= site_url('login') ?>" autocomplete="off">
            <div class="form-floating mb-3">
                <input type="text" name="username" id="username" class="form-control"
                       placeholder="Username" value="<?= esc(old('username')) ?>" required autofocus>
                <label for="username"><i class="cil-user me-1"></i> Username</label>
            </div>
            <div class="form-floating mb-3 position-relative">
                <input type="password" name="password" id="password" class="form-control"
                       placeholder="Password" required>
                <label for="password"><i class="cil-lock-locked me-1"></i> Password</label>
                <button type="button" class="btn btn-link btn-sm position-absolute end-0 top-50 translate-middle-y me-2 p-1"
                        id="toggle-pwd" tabindex="-1" style="text-decoration:none;">
                    <i class="cil-low-vision"></i>
                </button>
            </div>
            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                <i class="cil-account-logout me-1"></i> Masuk
            </button>
        </form>
        <div class="text-center text-muted small mt-3">
            &copy; <?= date('Y') ?> KAS-MIWH &middot; v.1.1.0 |
            <a href="https://inova.my.id" target="_blank">
  <span class="text-muted">LINKI Soft</span>
</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.0.2/dist/js/coreui.bundle.min.js"></script>
<script>
    (function () {
        var btn = document.getElementById('toggle-pwd');
        var pwd = document.getElementById('password');
        if (btn && pwd) {
            btn.addEventListener('click', function () {
                pwd.type = pwd.type === 'password' ? 'text' : 'password';
            });
        }
    })();
</script>
</body>
</html>
