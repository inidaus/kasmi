<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\TahunAjaranModel;
use App\Models\TransaksiModel;

class Transaksi extends BaseController
{
    protected TransaksiModel $model;
    protected KategoriModel $kategoriModel;
    protected TahunAjaranModel $tahunAjaranModel;

    public function __construct()
    {
        $this->model            = new TransaksiModel();
        $this->kategoriModel    = new KategoriModel();
        $this->tahunAjaranModel = new TahunAjaranModel();
    }

    public function index()
    {
        $filter = [
            'tanggal_dari'    => $this->request->getGet('tanggal_dari'),
            'tanggal_sampai'  => $this->request->getGet('tanggal_sampai'),
            'tahun_ajaran_id' => $this->request->getGet('tahun_ajaran_id'),
            'jenis'           => $this->request->getGet('jenis'),
        ];

        // Tampilkan transaksi terbaru di atas (urut DESC).
        $data = array_reverse($this->model->getTransaksi($filter));

        return view('transaksi/index', [
            'title'        => 'Transaksi',
            'data'         => $data,
            'tahunAjaran'  => $this->tahunAjaranModel->orderBy('tanggal_mulai', 'DESC')->findAll(),
            'filter'       => $filter,
        ]);
    }

    public function create()
    {
        return view('transaksi/form', [
            'title'    => 'Tambah Transaksi',
            'mode'     => 'create',
            'item'     => null,
            'kategori' => $this->kategoriModel->orderBy('jenis', 'ASC')->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $data = $this->prepareData($this->request->getPost());
        if (! $this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }
        return redirect()->to(site_url('transaksi'))->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = $this->model->find($id);
        if (! $item) {
            return redirect()->to(site_url('transaksi'))->with('error', 'Data tidak ditemukan.');
        }
        return view('transaksi/form', [
            'title'    => 'Edit Transaksi',
            'mode'     => 'edit',
            'item'     => $item,
            'kategori' => $this->kategoriModel->orderBy('jenis', 'ASC')->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $data = $this->prepareData($this->request->getPost());
        if (! $this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }
        return redirect()->to(site_url('transaksi'))->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to(site_url('transaksi'))->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Bersihkan input form & deteksi tahun ajaran otomatis dari tanggal.
     */
    protected function prepareData(array $post): array
    {
        $tanggal = $post['tanggal'] ?? date('Y-m-d H:i:s');
        if (strlen($tanggal) === 10) {
            $tanggal .= ' ' . date('H:i:s');
        }
        $tanggal = str_replace('T', ' ', $tanggal);

        $nominal = (string) ($post['nominal'] ?? '0');
        $nominal = preg_replace('/[^0-9]/', '', $nominal);

        $tahunAjaran = $this->tahunAjaranModel->getOrCreateByTanggal($tanggal);

        return [
            'tanggal'         => $tanggal,
            'jenis'           => $post['jenis'] ?? 'masuk',
            'nominal'         => $nominal === '' ? 0 : (int) $nominal,
            'kategori_id'     => (int) ($post['kategori_id'] ?? 0),
            'keterangan'      => $post['keterangan'] ?? null,
            'tahun_ajaran_id' => (int) $tahunAjaran['id'],
        ];
    }
}
