<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    public function run()
    {
        $kategori = [];
        foreach ($this->db->table('kategori')->get()->getResultArray() as $row) {
            $kategori[$row['nama']] = (int) $row['id'];
        }
        $tahun = [];
        foreach ($this->db->table('tahun_ajaran')->get()->getResultArray() as $row) {
            $tahun[$row['nama']] = (int) $row['id'];
        }

        $now = date('Y-m-d H:i:s');
        $rows = [
            // 2024/2025
            ['2024-07-15 08:00:00', 'masuk',  5000000, 'Uang Pendaftaran', 'Pendaftaran siswa baru', '2024/2025'],
            ['2024-08-05 09:00:00', 'masuk',  3500000, 'SPP',              'SPP Agustus',            '2024/2025'],
            ['2024-08-10 10:30:00', 'keluar',  500000, 'ATK',              'Pembelian ATK',          '2024/2025'],
            ['2024-09-01 09:00:00', 'masuk',  3500000, 'SPP',              'SPP September',          '2024/2025'],
            ['2024-09-25 14:00:00', 'keluar', 2500000, 'Gaji Guru',        'Gaji September',         '2024/2025'],
            ['2025-01-10 09:00:00', 'masuk',  3500000, 'SPP',              'SPP Januari',            '2024/2025'],
            ['2025-02-15 11:00:00', 'keluar',  750000, 'Listrik & Air',    'Tagihan Februari',       '2024/2025'],
            // 2025/2026
            ['2025-07-10 08:00:00', 'masuk',  6000000, 'Uang Pendaftaran', 'PSB 2025/2026',          '2025/2026'],
            ['2025-08-05 09:00:00', 'masuk',  4000000, 'SPP',              'SPP Agustus',            '2025/2026'],
            ['2025-08-12 10:00:00', 'keluar', 1200000, 'ATK',              'ATK awal tahun ajaran',  '2025/2026'],
            ['2025-09-01 09:00:00', 'masuk',  4000000, 'SPP',              'SPP September',          '2025/2026'],
            ['2025-09-20 14:00:00', 'keluar', 3000000, 'Gaji Guru',        'Gaji September',         '2025/2026'],
            ['2025-10-05 09:00:00', 'masuk',  4000000, 'SPP',              'SPP Oktober',            '2025/2026'],
            ['2025-10-18 13:00:00', 'keluar',  850000, 'Listrik & Air',    'Tagihan Oktober',        '2025/2026'],
            ['2025-11-02 09:30:00', 'masuk',  2500000, 'Bantuan Donatur',  'Donasi alumni',          '2025/2026'],
            ['2025-12-08 11:00:00', 'keluar', 1500000, 'Kegiatan Sekolah', 'Lomba akhir semester',   '2025/2026'],
        ];

        $data = [];
        foreach ($rows as $r) {
            $data[] = [
                'tanggal'         => $r[0],
                'jenis'           => $r[1],
                'nominal'         => $r[2],
                'kategori_id'     => $kategori[$r[3]] ?? null,
                'keterangan'      => $r[4],
                'tahun_ajaran_id' => $tahun[$r[5]] ?? null,
                'created_at'      => $now,
                'updated_at'      => $now,
            ];
        }
        $this->db->table('transaksi')->insertBatch($data);
    }
}
