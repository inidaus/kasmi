<?php

namespace App\Controllers;

use App\Models\TahunAjaranModel;

class TahunAjaran extends BaseController
{
    protected TahunAjaranModel $model;

    public function __construct()
    {
        $this->model = new TahunAjaranModel();
    }

    public function index()
    {
        return view('tahun_ajaran/index', [
            'title' => 'Tahun Ajaran',
            'data'  => $this->model->orderBy('tanggal_mulai', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('tahun_ajaran/form', [
            'title'  => 'Tambah Tahun Ajaran',
            'mode'   => 'create',
            'item'   => null,
        ]);
    }

    public function store()
    {
        $post = $this->request->getPost();
        if (! $this->model->insert($post)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }
        if (($post['status'] ?? 'tidak') === 'aktif') {
            $id = $this->model->getInsertID();
            $this->model->where('id !=', $id)->set('status', 'tidak')->update();
        }
        return redirect()->to(site_url('tahun-ajaran'))->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = $this->model->find($id);
        if (! $item) {
            return redirect()->to(site_url('tahun-ajaran'))->with('error', 'Data tidak ditemukan.');
        }
        return view('tahun_ajaran/form', [
            'title' => 'Edit Tahun Ajaran',
            'mode'  => 'edit',
            'item'  => $item,
        ]);
    }

    public function update($id)
    {
        $post = $this->request->getPost();
        if (! $this->model->update($id, $post)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }
        if (($post['status'] ?? 'tidak') === 'aktif') {
            $this->model->where('id !=', $id)->set('status', 'tidak')->update();
        }
        return redirect()->to(site_url('tahun-ajaran'))->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function delete($id)
    {
        $db    = \Config\Database::connect();
        $count = $db->table('transaksi')->where('tahun_ajaran_id', $id)->countAllResults();
        if ($count > 0) {
            return redirect()->to(site_url('tahun-ajaran'))
                ->with('error', 'Tidak dapat menghapus, masih ada transaksi pada tahun ajaran ini.');
        }
        $this->model->delete($id);
        return redirect()->to(site_url('tahun-ajaran'))->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    public function aktifkan($id)
    {
        $this->model->nonaktifkanSemua();
        $this->model->update($id, ['status' => 'aktif']);
        return redirect()->to(site_url('tahun-ajaran'))->with('success', 'Tahun ajaran berhasil diaktifkan.');
    }
}
