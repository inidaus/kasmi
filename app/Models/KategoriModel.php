<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table            = 'kategori';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['nama', 'jenis'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nama'  => 'required|max_length[100]',
        'jenis' => 'required|in_list[masuk,keluar]',
    ];

    protected $validationMessages = [
        'nama' => [
            'required' => 'Nama kategori wajib diisi.',
        ],
        'jenis' => [
            'required' => 'Jenis kategori wajib dipilih.',
            'in_list'  => 'Jenis kategori tidak valid.',
        ],
    ];

    public function getByJenis(string $jenis): array
    {
        return $this->where('jenis', $jenis)->orderBy('nama', 'ASC')->findAll();
    }
}
