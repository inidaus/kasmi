<?php

if (! function_exists('rupiah')) {
    /**
     * Format angka menjadi Rupiah, mis: 1500000 -> "Rp 1.500.000".
     */
    function rupiah($nilai, bool $denganSimbol = true): string
    {
        $nilai = (float) ($nilai ?? 0);
        $angka = number_format($nilai, 0, ',', '.');
        return $denganSimbol ? 'Rp ' . $angka : $angka;
    }
}

if (! function_exists('tanggal_id')) {
    /**
     * Format tanggal Indonesia, mis: 2025-08-05 -> "5 Agustus 2025".
     */
    function tanggal_id(?string $tanggal, bool $denganJam = false): string
    {
        if (empty($tanggal)) {
            return '-';
        }
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $ts  = strtotime($tanggal);
        $hsl = (int) date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
        if ($denganJam) {
            $hsl .= ' ' . date('H:i', $ts);
        }
        return $hsl;
    }
}

if (! function_exists('nama_bulan')) {
    function nama_bulan(int $bulan): string
    {
        $nama = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $nama[$bulan] ?? '-';
    }
}

if (! function_exists('badge_jenis')) {
    function badge_jenis(string $jenis): string
    {
        if ($jenis === 'masuk') {
            return '<span class="badge bg-success-subtle text-success border border-success-subtle">Pemasukan</span>';
        }
        return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Pengeluaran</span>';
    }
}
