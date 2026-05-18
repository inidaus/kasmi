<?php

namespace App\Models;

use CodeIgniter\Model;

class TahunAjaranModel extends Model
{
    protected $table            = 'tahun_ajaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama', 'tanggal_mulai', 'tanggal_selesai', 'status'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nama'            => 'required|max_length[20]|is_unique[tahun_ajaran.nama,id,{id}]',
        'tanggal_mulai'   => 'required|valid_date',
        'tanggal_selesai' => 'required|valid_date',
        'status'          => 'required|in_list[aktif,tidak]',
    ];

    protected $validationMessages = [
        'nama' => [
            'required'  => 'Nama tahun ajaran wajib diisi.',
            'is_unique' => 'Nama tahun ajaran sudah digunakan.',
        ],
    ];

    public function getAktif()
    {
        return $this->where('status', 'aktif')->first();
    }

    public function nonaktifkanSemua(): void
    {
        $this->set('status', 'tidak')->where('status', 'aktif')->update();
    }

    /**
     * Cari tahun ajaran berdasarkan tanggal transaksi.
     * Periode tahun ajaran: 1 Juli (tahun X) - 30 Juni (tahun X+1).
     * Jika belum ada record, otomatis dibuat (status tidak aktif).
     */
    public function getOrCreateByTanggal(string $tanggal): array
    {
        $ts    = strtotime($tanggal);
        $bulan = (int) date('n', $ts);
        $tahun = (int) date('Y', $ts);

        if ($bulan >= 7) {
            $awal   = $tahun;
            $akhir  = $tahun + 1;
        } else {
            $awal   = $tahun - 1;
            $akhir  = $tahun;
        }

        $nama = $awal . '/' . $akhir;
        $row  = $this->where('nama', $nama)->first();
        if ($row) {
            return $row;
        }

        $data = [
            'nama'            => $nama,
            'tanggal_mulai'   => $awal . '-07-01',
            'tanggal_selesai' => $akhir . '-06-30',
            'status'          => 'tidak',
        ];
        $id = $this->insert($data, true);
        return $this->find($id);
    }
}
