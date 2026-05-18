<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $data = [
            ['nama' => 'SPP',                'jenis' => 'masuk',  'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Uang Pendaftaran',   'jenis' => 'masuk',  'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Uang Kegiatan',      'jenis' => 'masuk',  'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Bantuan Donatur',    'jenis' => 'masuk',  'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Gaji Guru',          'jenis' => 'keluar', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'ATK',                'jenis' => 'keluar', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Listrik & Air',      'jenis' => 'keluar', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Kegiatan Sekolah',   'jenis' => 'keluar', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Pemeliharaan',       'jenis' => 'keluar', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('kategori')->insertBatch($data);
    }
}
