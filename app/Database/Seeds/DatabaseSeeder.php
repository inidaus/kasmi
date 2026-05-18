<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('TahunAjaranSeeder');
        $this->call('KategoriSeeder');
        $this->call('TransaksiSeeder');
        $this->call('UserSeeder');
    }
}
