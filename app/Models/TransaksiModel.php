<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'tanggal', 'jenis', 'nominal', 'kategori_id', 'keterangan', 'tahun_ajaran_id',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'tanggal'         => 'required|valid_date',
        'jenis'           => 'required|in_list[masuk,keluar]',
        'nominal'         => 'required|numeric|greater_than[0]',
        'kategori_id'     => 'required|is_natural_no_zero',
        'tahun_ajaran_id' => 'required|is_natural_no_zero',
    ];

    protected $validationMessages = [
        'tanggal' => [
            'required'   => 'Tanggal wajib diisi.',
            'valid_date' => 'Format tanggal tidak valid.',
        ],
        'nominal' => [
            'required'     => 'Nominal wajib diisi.',
            'numeric'      => 'Nominal harus berupa angka.',
            'greater_than' => 'Nominal harus lebih besar dari 0.',
        ],
        'kategori_id' => [
            'required' => 'Kategori wajib dipilih.',
        ],
    ];

    /**
     * Ambil transaksi lengkap dengan join kategori & tahun ajaran.
     * Filter opsional: tanggal_dari, tanggal_sampai, tahun_ajaran_id, jenis.
     */
    public function getTransaksi(array $filter = []): array
    {
        $builder = $this->select('transaksi.*, kategori.nama AS kategori_nama, tahun_ajaran.nama AS tahun_ajaran_nama')
            ->join('kategori', 'kategori.id = transaksi.kategori_id', 'left')
            ->join('tahun_ajaran', 'tahun_ajaran.id = transaksi.tahun_ajaran_id', 'left');

        if (! empty($filter['tanggal_dari'])) {
            $builder->where('DATE(transaksi.tanggal) >=', $filter['tanggal_dari']);
        }
        if (! empty($filter['tanggal_sampai'])) {
            $builder->where('DATE(transaksi.tanggal) <=', $filter['tanggal_sampai']);
        }
        if (! empty($filter['tahun_ajaran_id'])) {
            $builder->where('transaksi.tahun_ajaran_id', $filter['tahun_ajaran_id']);
        }
        if (! empty($filter['jenis'])) {
            $builder->where('transaksi.jenis', $filter['jenis']);
        }

        return $builder->orderBy('transaksi.tanggal', 'ASC')
            ->orderBy('transaksi.id', 'ASC')
            ->findAll();
    }

    public function totalByJenis(string $jenis, array $filter = []): float
    {
        $builder = $this->selectSum('nominal', 'total')->where('jenis', $jenis);
        if (! empty($filter['tanggal_dari'])) {
            $builder->where('DATE(tanggal) >=', $filter['tanggal_dari']);
        }
        if (! empty($filter['tanggal_sampai'])) {
            $builder->where('DATE(tanggal) <=', $filter['tanggal_sampai']);
        }
        if (! empty($filter['tahun_ajaran_id'])) {
            $builder->where('tahun_ajaran_id', $filter['tahun_ajaran_id']);
        }
        $row = $builder->get()->getRowArray();
        return (float) ($row['total'] ?? 0);
    }

    /**
     * Saldo sebelum tanggal tertentu (untuk perhitungan saldo awal).
     */
    public function saldoSebelum(string $tanggal): float
    {
        $masuk = (float) ($this->selectSum('nominal', 'total')
            ->where('jenis', 'masuk')
            ->where('DATE(tanggal) <', $tanggal)
            ->get()->getRowArray()['total'] ?? 0);

        $keluar = (float) ($this->selectSum('nominal', 'total')
            ->where('jenis', 'keluar')
            ->where('DATE(tanggal) <', $tanggal)
            ->get()->getRowArray()['total'] ?? 0);

        return $masuk - $keluar;
    }

    public function saldoTotal(): float
    {
        return $this->totalByJenis('masuk') - $this->totalByJenis('keluar');
    }

    /**
     * Rekap per kategori untuk jenis tertentu (masuk/keluar).
     * Mengembalikan array: [['kategori_id', 'kategori_nama', 'total', 'jumlah']].
     */
    public function rekapPerKategori(string $jenis, array $filter = []): array
    {
        $builder = $this->select('transaksi.kategori_id, kategori.nama AS kategori_nama, SUM(transaksi.nominal) AS total, COUNT(transaksi.id) AS jumlah')
            ->join('kategori', 'kategori.id = transaksi.kategori_id', 'left')
            ->where('transaksi.jenis', $jenis)
            ->groupBy('transaksi.kategori_id, kategori.nama')
            ->orderBy('total', 'DESC');

        if (! empty($filter['tanggal_dari'])) {
            $builder->where('DATE(transaksi.tanggal) >=', $filter['tanggal_dari']);
        }
        if (! empty($filter['tanggal_sampai'])) {
            $builder->where('DATE(transaksi.tanggal) <=', $filter['tanggal_sampai']);
        }
        if (! empty($filter['tahun_ajaran_id'])) {
            $builder->where('transaksi.tahun_ajaran_id', $filter['tahun_ajaran_id']);
        }
        return $builder->findAll();
    }
}
