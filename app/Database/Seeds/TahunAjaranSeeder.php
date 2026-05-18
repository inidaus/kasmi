<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TahunAjaranSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $data = [
            [
                'nama'            => '2024/2025',
                'tanggal_mulai'   => '2024-07-01',
                'tanggal_selesai' => '2025-06-30',
                'status'          => 'tidak',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'nama'            => '2025/2026',
                'tanggal_mulai'   => '2025-07-01',
                'tanggal_selesai' => '2026-06-30',
                'status'          => 'aktif',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];
        $this->db->table('tahun_ajaran')->ignore(true)->insertBatch($data);
    }
}
