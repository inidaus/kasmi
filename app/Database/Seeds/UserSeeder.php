<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $data = [
            [
                'username'      => 'admin',
                'nama'          => 'Administrator',
                'email'         => 'admin@miwahasedati.sch.id',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'status'        => 'aktif',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'username'      => 'bendahara',
                'nama'          => "Amirotul Mu'minah, S. E",
                'email'         => null,
                'password_hash' => password_hash('bendahara123', PASSWORD_DEFAULT),
                'role'          => 'bendahara',
                'status'        => 'aktif',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $builder = $this->db->table('users');
        foreach ($data as $row) {
            $exists = $builder->where('username', $row['username'])->countAllResults(false);
            $builder->resetQuery();
            if (! $exists) {
                $builder->insert($row);
            }
        }
    }
}
