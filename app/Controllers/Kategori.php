<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class Kategori extends BaseController
{
    protected KategoriModel $model;

    public function __construct()
    {
        $this->model = new KategoriModel();
    }

    public function index()
    {
        return view('kategori/index', [
            'title' => 'Kategori',
            'data'  => $this->model->orderBy('jenis', 'ASC')->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('kategori/form', [
            'title' => 'Tambah Kategori',
            'mode'  => 'create',
            'item'  => null,
        ]);
    }

    public function store()
    {
        if (! $this->model->insert($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }
        return redirect()->to(site_url('kategori'))->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = $this->model->find($id);
        if (! $item) {
            return redirect()->to(site_url('kategori'))->with('error', 'Data tidak ditemukan.');
        }
        return view('kategori/form', [
            'title' => 'Edit Kategori',
            'mode'  => 'edit',
            'item'  => $item,
        ]);
    }

    public function update($id)
    {
        if (! $this->model->update($id, $this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }
        return redirect()->to(site_url('kategori'))->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $db    = \Config\Database::connect();
        $count = $db->table('transaksi')->where('kategori_id', $id)->countAllResults();
        if ($count > 0) {
            return redirect()->to(site_url('kategori'))
                ->with('error', 'Tidak dapat menghapus, masih ada transaksi pada kategori ini.');
        }
        $this->model->delete($id);
        return redirect()->to(site_url('kategori'))->with('success', 'Kategori berhasil dihapus.');
    }
}
