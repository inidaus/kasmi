<?php

if (! function_exists('current_user')) {
    /**
     * Ambil data user yang sedang login dari session, atau null jika belum login.
     */
    function current_user(): ?array
    {
        $u = session('user');
        return is_array($u) && ! empty($u['id']) ? $u : null;
    }
}

if (! function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return current_user() !== null;
    }
}

if (! function_exists('has_role')) {
    /**
     * Cek apakah user saat ini memiliki salah satu role yang diberikan.
     */
    function has_role(string ...$roles): bool
    {
        $u = current_user();
        if (! $u) {
            return false;
        }
        return in_array($u['role'] ?? '', $roles, true);
    }
}

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return has_role('admin');
    }
}

if (! function_exists('user_can')) {
    /**
     * Izin granular berdasarkan role. Bendahara dilarang akses master & edit transaksi.
     */
    function user_can(string $action): bool
    {
        $u = current_user();
        if (! $u) {
            return false;
        }
        $role = $u['role'] ?? '';
        if ($role === 'admin') {
            return true;
        }
        $bendaharaAllowed = [
            'view.dashboard', 'view.transaksi', 'view.bukukas', 'view.laporan', 'view.profil',
        ];
        return in_array($action, $bendaharaAllowed, true);
    }
}

if (! function_exists('label_role')) {
    function label_role(string $role): string
    {
        return $role === 'admin' ? 'Administrator' : 'Bendahara';
    }
}

if (! function_exists('initial_avatar')) {
    /**
     * Ambil 1-2 huruf inisial dari nama untuk avatar bulat.
     */
    function initial_avatar(string $nama): string
    {
        $nama = trim($nama);
        if ($nama === '') {
            return '?';
        }
        $parts = preg_split('/\s+/', $nama);
        $first = mb_substr($parts[0], 0, 1);
        $last  = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';
        return mb_strtoupper($first . $last);
    }
}
