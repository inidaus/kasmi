<?php
/**
 * @var string $title
 */
$uri  = service('uri');
$seg1 = $uri->getSegment(1);
$me   = current_user();
if (! function_exists('_active')) {
    function _active($needle, $current): string
    {
        return $needle === $current ? 'active' : '';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= esc($title ?? 'KAS-MIWH') ?> &middot; KAS-MIWH</title>

    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon.ico') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/img/favicon-16x16.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/img/favicon-32x32.png') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">

    <link rel="manifest" href="<?= base_url('manifest.webmanifest') ?>">
    <meta name="theme-color" content="#0d6efd">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="KAS-MIWH">
    <meta name="application-name" content="KAS-MIWH">
    <meta name="mobile-web-app-capable" content="yes">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.0.2/dist/css/coreui.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@coreui/icons@3.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <script>
        (function () {
            var stored = localStorage.getItem('kasmi-theme') || 'auto';
            var apply = function (mode) {
                var resolved = mode;
                if (mode === 'auto') {
                    resolved = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-coreui-theme', resolved);
            };
            apply(stored);
            if (window.matchMedia) {
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
                    if ((localStorage.getItem('kasmi-theme') || 'auto') === 'auto') apply('auto');
                });
            }
        })();
    </script>
    <style>
        body { background:#f5f7fb; }

        /* Sidebar brand: logo besar + nama aplikasi di bawah (desktop full mode). */
        #sidebar .sidebar-brand {
            flex-direction: column; gap: .5rem; height: auto; padding: 1rem .5rem;
            font-weight: 700; letter-spacing: .5px;
            justify-content: center; align-items: center;
        }
        #sidebar .sidebar-brand-full {
            display: flex; flex-direction: column; align-items: center; gap: .5rem;
            width: 100%;
        }
        #sidebar .sidebar-brand-full img { width: 100px; height: 100px; object-fit: contain; }
        #sidebar .sidebar-brand-full .brand-name { font-size: 1rem; letter-spacing: 1px; }
        #sidebar .sidebar-brand-narrow {
            display: none; justify-content: center; align-items: center; width: 100%;
        }
        #sidebar .sidebar-brand-narrow img { width: 32px; height: 32px; object-fit: contain; }

        /* Saat narrow/unfoldable: tampilkan hanya logo kecil di tengah. */
        #sidebar.sidebar-narrow-unfoldable:not(:hover) .sidebar-brand,
        #sidebar.sidebar-narrow:not(:hover) .sidebar-brand { padding: .75rem .25rem; }
        #sidebar.sidebar-narrow-unfoldable:not(:hover) .sidebar-brand-full,
        #sidebar.sidebar-narrow:not(:hover) .sidebar-brand-full { display: none; }
        #sidebar.sidebar-narrow-unfoldable:not(:hover) .sidebar-brand-narrow,
        #sidebar.sidebar-narrow:not(:hover) .sidebar-brand-narrow { display: flex; }
        #sidebar.sidebar-narrow-unfoldable:hover .sidebar-brand-narrow { display: none; }

        /* Logo di header (hanya tampil di mobile, sidebar tersembunyi). */
        .header-brand-mobile {
            display: inline-flex; align-items: center; gap: .5rem; font-weight: 700;
            color: inherit; text-decoration: none; letter-spacing: .5px;
        }
        .header-brand-mobile img { width: 32px; height: 32px; object-fit: contain; }
        .header-brand-mobile .brand-name { font-size: 1rem; }

        /* Theme switcher icon-only buttons. */
        .theme-switcher .nav-link { padding: .5rem .65rem; cursor: pointer; }
        .theme-switcher .dropdown-item.active { font-weight: 600; }

        /* User avatar di header. */
        .user-menu .nav-link { display: flex; align-items: center; gap: .5rem; padding: .35rem .5rem; }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg,#0a5d2e,#20c997);
            color: #fff; font-weight: 700; letter-spacing: .5px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: .85rem; flex: 0 0 auto;
        }
        .user-meta { line-height: 1.1; text-align: left; }
        .user-meta .uname { font-weight: 600; font-size: .85rem; color: inherit; }
        .user-meta .urole { font-size: .7rem; color: #6c757d; text-transform: uppercase; letter-spacing: .5px; }
        [data-coreui-theme="dark"] .user-meta .urole { color: #adb5bd; }

        /* Toast container floating top-right. */
        .toast-container.kasmi-toast { z-index: 1080; }
        .kasmi-toast .toast { min-width: 280px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,.15); border-radius: .75rem; overflow: hidden; }
        .kasmi-toast .toast .toast-body { padding: .85rem 1rem; font-size: .9rem; }
        .kasmi-toast .toast.tt-success { background: #198754; color: #fff; }
        .kasmi-toast .toast.tt-error   { background: #dc3545; color: #fff; }
        .kasmi-toast .toast.tt-warning { background: #fd7e14; color: #fff; }
        .kasmi-toast .toast.tt-info    { background: #0dcaf0; color: #042c3a; }
        .kasmi-toast .toast .btn-close { filter: brightness(0) invert(1); opacity: .85; }
        .kasmi-toast .toast.tt-info .btn-close { filter: none; }

        .stat-card .icon { width:48px; height:48px; display:flex; align-items:center; justify-content:center;
            border-radius:12px; font-size:22px; }
        .stat-card .label { color:#768192; font-size:.85rem; text-transform:uppercase; letter-spacing:.5px; }
        .stat-card .value { font-size:1.6rem; font-weight:700; }
        .table thead { background:#f0f2f7; }
        .nominal-masuk { color:#198754; font-weight:600; }
        .nominal-keluar { color:#dc3545; font-weight:600; }
        /* Kolom nominal Rupiah tidak boleh terlipat agar angka triliunan tetap satu baris. */
        .col-nominal { min-width: 180px; }
        .col-nominal, td.nominal-masuk, td.nominal-keluar { white-space: nowrap; }

        /* Dark theme tweaks. */
        [data-coreui-theme="dark"] body { background:#1a1d24; }
        [data-coreui-theme="dark"] .table thead { background:#2a2f38; }
        [data-coreui-theme="dark"] .header-brand-mobile { color:#e9ecef; }
        [data-coreui-theme="dark"] .bg-white { background-color:#212631 !important; }
        [data-coreui-theme="dark"] .border-bottom { border-color:#2a2f38 !important; }
        [data-coreui-theme="dark"] .border-top { border-color:#2a2f38 !important; }

        /* Print-only blok (default tersembunyi di layar). */
        .print-only { display: none; }

        @media print {
            @page { size: 215.9mm 330.2mm; margin: 5mm 15mm; }
            html, body { background:#fff !important; color:#000 !important; }
            .sidebar, .header, footer.footer, .no-print { display: none !important; }
            .wrapper { margin: 0 !important; }
            .body { padding: 0 !important; }
            .container-lg, .container-fluid { max-width: 100% !important; padding: 0 !important; }
            .card { border: none !important; box-shadow: none !important; background: transparent !important; }
            .card-header { background: transparent !important; padding-left: 0 !important; padding-right: 0 !important; }
            .card-body { padding-left: 0 !important; padding-right: 0 !important; }
            .alert { display: none !important; }
            /* Paksa ekspansi accordion saat dicetak. */
            .accordion, .accordion-item { border: none !important; background: transparent !important; }
            .accordion-button { padding: .25rem 0 !important; background: transparent !important; box-shadow: none !important; color:#000 !important; }
            .accordion-button::after { display: none !important; }
            .accordion-collapse { display: block !important; visibility: visible !important; height: auto !important; }
            .accordion-body { padding: 0 0 .5rem !important; }
            .print-only { display: block !important; }
            table { color:#000 !important; }
            .nominal-masuk { color:#000 !important; }
            .nominal-keluar { color:#000 !important; }
            a[href]::after { content: ""; }

            /* Tabel laporan: font kecil, padding rapat, kolom Tanggal & Nominal tidak terlipat. */
            .body .card .table { font-size: 9pt; margin-bottom: 0; }
            .body .card .table th,
            .body .card .table td { padding: 3px 6px !important; line-height: 1.25; vertical-align: middle; }
            .body .card .table td:first-child,
            .body .card .table th:first-child,
            .body .card .table td:last-child,
            .body .card .table th:last-child { white-space: nowrap; }
            .body .card .table .badge { font-size: 8pt; padding: .2em .45em; font-weight: 600; }

            /* Ringkas kartu ringkasan agar 4 kartu tetap satu baris dan compact. */
            .body .card .fs-5 { font-size: 11pt !important; }
            .body .card .text-muted.small { font-size: 8.5pt !important; }
            .row.g-3 { --cui-gutter-y: .25rem; --cui-gutter-x: .5rem; }
            .card-header strong { font-size: 10.5pt; }
            /* Paksa 4 kartu ringkasan tetap sejajar saat cetak walau di layar stack (mobile). */
            .row-summary > [class*="col-"] { flex: 0 0 25% !important; max-width: 25% !important; width: 25% !important; }

            /* Kop dijaga menempel ke konten di bawahnya, dan kartu ringkasan kecil
               (4 kartu di .row.g-3) tetap utuh; kartu tabel detail panjang boleh
               memecah halaman secara natural agar tidak menyisakan whitespace. */
            .print-header { page-break-after: avoid; }
            .row.g-3 > [class*="col-"] > .card { page-break-inside: avoid; }
            thead { display: table-header-group; }
            tfoot { display: table-row-group; }
            tr, th, td { page-break-inside: avoid; }
        }
        a {
  text-decoration: none; /* hilangkan garis bawah default */
}

a:hover .text-muted {
  color: #0d6efd !important; /* warna biru saat dihover */
  text-decoration: underline;
  transition: color 0.2s ease;
  cursor: pointer;
}
    </style>
</head>
<body>
<div class="sidebar sidebar-dark sidebar-fixed sidebar-narrow-unfoldable" id="sidebar">
    <div class="sidebar-brand d-none d-md-flex">
        <span class="sidebar-brand-full">
            <img src="<?= base_url('assets/img/logomi.png') ?>" alt="KAS-MIWH">
            <span class="brand-name">KAS-MIWH</span>
        </span>
        <span class="sidebar-brand-narrow">
            <img src="<?= base_url('assets/img/logomi.png') ?>" alt="KAS-MIWH">
        </span>
    </div>
    <ul class="sidebar-nav" data-coreui="navigation">
        <li class="nav-item">
            <a class="nav-link <?= _active('dashboard', $seg1) ?> <?= $seg1 === '' ? 'active' : '' ?>"
               href="<?= site_url('dashboard') ?>"><i class="nav-icon cil-speedometer"></i> Dashboard</a>
        </li>
        <?php if (is_admin()) : ?>
        <li class="nav-title">Master Data</li>
        <li class="nav-item">
            <a class="nav-link <?= _active('tahun-ajaran', $seg1) ?>" href="<?= site_url('tahun-ajaran') ?>">
                <i class="nav-icon cil-calendar"></i> Tahun Ajaran</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= _active('kategori', $seg1) ?>" href="<?= site_url('kategori') ?>">
                <i class="nav-icon cil-tags"></i> Kategori</a>
        </li>
        <?php endif; ?>
        <li class="nav-title">Keuangan</li>
        <li class="nav-item">
            <a class="nav-link <?= _active('transaksi', $seg1) ?>" href="<?= site_url('transaksi') ?>">
                <i class="nav-icon cil-list"></i> Transaksi</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= _active('buku-kas', $seg1) ?>" href="<?= site_url('buku-kas') ?>">
                <i class="nav-icon cil-book"></i> Buku Kas</a>
        </li>
        <li class="nav-title">Laporan</li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('laporan/bulanan') ?>">
                <i class="nav-icon cil-chart"></i> Laporan Bulanan</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('laporan/tahunan') ?>">
                <i class="nav-icon cil-chart-line"></i> Rekap Tahunan</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('laporan/tahun-ajaran') ?>">
                <i class="nav-icon cil-graph"></i> Laporan Tahun Ajaran</a>
        </li>
        <?php if (is_admin()) : ?>
        <li class="nav-title">Pengaturan</li>
        <li class="nav-item">
            <a class="nav-link <?= _active('pengguna', $seg1) ?>" href="<?= site_url('pengguna') ?>">
                <i class="nav-icon cil-people"></i> Manajemen Pengguna</a>
        </li>
        <?php endif; ?>
    </ul>
    <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"></button>
</div>

<div class="wrapper d-flex flex-column min-vh-100">
    <header class="header header-sticky mb-4 p-0 shadow-sm bg-white">
        <div class="container-fluid border-bottom px-4">
            <button class="header-toggler" type="button" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()" style="margin-inline-start: -14px;">
                <i class="cil-menu fs-4"></i>
            </button>
            <a class="header-brand-mobile d-md-none ms-2" href="<?= site_url('dashboard') ?>">
                <img src="<?= base_url('assets/img/logomi.png') ?>" alt="KAS-MIWH">
                <span class="brand-name">KAS-MIWH</span>
            </a>
            <ul class="header-nav ms-auto align-items-center">
                <li class="nav-item d-none d-sm-inline-flex">
                    <span class="nav-link text-muted"> &middot; <?= tanggal_id(date('Y-m-d')) ?></span>
                </li>
                <li class="nav-item dropdown theme-switcher" id="theme-switcher">
                    <a class="nav-link" data-coreui-toggle="dropdown" role="button" aria-expanded="false" title="Tema">
                        <i class="cil-sun" data-theme-icon="light"></i>
                        <i class="cil-moon" data-theme-icon="dark" style="display:none;"></i>
                        <i class="cil-contrast" data-theme-icon="auto" style="display:none;"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><button class="dropdown-item" type="button" data-theme-value="light"><i class="cil-sun me-2"></i>Light</button></li>
                        <li><button class="dropdown-item" type="button" data-theme-value="dark"><i class="cil-moon me-2"></i>Dark</button></li>
                        <li><button class="dropdown-item" type="button" data-theme-value="auto"><i class="cil-contrast me-2"></i>Auto</button></li>
                    </ul>
                </li>
                <?php if ($me) : ?>
                <li class="nav-item dropdown user-menu">
                    <a class="nav-link" data-coreui-toggle="dropdown" role="button" aria-expanded="false">
                        <span class="user-avatar"><?= esc(initial_avatar($me['nama'])) ?></span>
                        <span class="user-meta d-none d-sm-flex flex-column">
                            <span class="uname"><?= esc($me['nama']) ?></span>
                            <span class="urole"><?= esc(label_role($me['role'])) ?></span>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li class="px-3 py-2 d-sm-none">
                            <div class="fw-semibold small"><?= esc($me['nama']) ?></div>
                            <div class="text-muted small text-uppercase"><?= esc(label_role($me['role'])) ?></div>
                        </li>
                        <li class="d-sm-none"><hr class="dropdown-divider my-1"></li>
                        <li><a class="dropdown-item" href="<?= site_url('profil') ?>"><i class="cil-user me-2"></i> Profil Saya</a></li>
                        <?php if (is_admin()) : ?>
                            <li><a class="dropdown-item" href="<?= site_url('pengguna') ?>"><i class="cil-people me-2"></i> Manajemen Pengguna</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li><a class="dropdown-item text-danger" href="<?= site_url('logout') ?>"><i class="cil-account-logout me-2"></i> Logout</a></li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </header>

    <?php
        $flashSuccess = session('success');
        $flashError   = session('error');
        $flashErrors  = (array) session('errors');
    ?>
    <div class="toast-container kasmi-toast position-fixed top-0 end-0 p-3 no-print" id="kasmi-toast-container"></div>

    <div class="body flex-grow-1">
        <div class="container-lg px-4">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <footer class="footer bg-white border-top py-3">
        <div class="container-lg px-4 d-flex justify-content-between flex-wrap gap-2">
            <span>&copy; <?= date('Y') ?> KAS-MIWH v.1.1.0 &middot; Manajemen KAS MI Wachid Hasjim Sedati</span>
            <a href="https://inova.my.id" target="_blank">
  <span class="text-muted">LINKI Soft</span>
</a>
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.0.2/dist/js/coreui.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script>
    $(function () {
        $('.datatable').DataTable({
            responsive: true,
            language: {
                search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data', zeroRecords: 'Data tidak ditemukan',
                paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
            },
            order: []
        });
    });
</script>
<?= $this->renderSection('scripts') ?>
<script>
    (function () {
        var KEY = 'kasmi-theme';
        var sw  = document.getElementById('theme-switcher');
        if (!sw) return;
        var icons = sw.querySelectorAll('[data-theme-icon]');
        var items = sw.querySelectorAll('[data-theme-value]');
        var sync = function () {
            var mode = localStorage.getItem(KEY) || 'auto';
            icons.forEach(function (el) { el.style.display = (el.getAttribute('data-theme-icon') === mode) ? '' : 'none'; });
            items.forEach(function (el) { el.classList.toggle('active', el.getAttribute('data-theme-value') === mode); });
        };
        items.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var mode = btn.getAttribute('data-theme-value');
                localStorage.setItem(KEY, mode);
                var resolved = (mode === 'auto')
                    ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                    : mode;
                document.documentElement.setAttribute('data-coreui-theme', resolved);
                sync();
            });
        });
        sync();
    })();
</script>
<script>
    (function () {
        var icons = {
            success: '<i class="cil-check-circle me-2"></i>',
            error:   '<i class="cil-warning me-2"></i>',
            warning: '<i class="cil-bell me-2"></i>',
            info:    '<i class="cil-info me-2"></i>'
        };
        window.kasmiToast = function (type, message, opts) {
            opts = opts || {};
            var container = document.getElementById('kasmi-toast-container');
            if (!container || !window.coreui) return;
            type = ['success','error','warning','info'].indexOf(type) >= 0 ? type : 'info';
            var el = document.createElement('div');
            el.className = 'toast tt-' + type;
            el.setAttribute('role', 'alert');
            el.setAttribute('aria-live', 'assertive');
            el.setAttribute('aria-atomic', 'true');
            el.innerHTML = '<div class="d-flex">'
                + '<div class="toast-body">' + (icons[type] || '') + message + '</div>'
                + '<button type="button" class="btn-close me-2 m-auto" data-coreui-dismiss="toast" aria-label="Close"></button>'
                + '</div>';
            container.appendChild(el);
            var t = new coreui.Toast(el, { delay: opts.delay || 4500, autohide: opts.autohide !== false });
            el.addEventListener('hidden.coreui.toast', function () { el.remove(); });
            t.show();
        };
    })();
    <?php if ($flashSuccess) : ?>kasmiToast('success', <?= json_encode((string) $flashSuccess) ?>);<?php endif; ?>
    <?php if ($flashError) : ?>kasmiToast('error', <?= json_encode((string) $flashError) ?>);<?php endif; ?>
    <?php if (! empty($flashErrors)) : ?>
        <?php foreach ($flashErrors as $err) : ?>
        kasmiToast('error', <?= json_encode((string) $err) ?>);
        <?php endforeach; ?>
    <?php endif; ?>
</script>
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('<?= base_url('sw.js') ?>', { scope: '<?= base_url() ?>' })
                .catch(function (err) { console.warn('SW registration failed:', err); });
        });
    }
</script>
</body>
</html>
