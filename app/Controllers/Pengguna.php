<?php

namespace App\Controllers;

use App\Models\UserModel;

class Pengguna extends BaseController
{
    protected UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index()
    {
        return view('pengguna/index', [
            'title' => 'Manajemen Pengguna',
            'data'  => $this->model->orderBy('role', 'ASC')->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('pengguna/form', [
            'title' => 'Tambah Pengguna',
            'mode'  => 'create',
            'item'  => null,
        ]);
    }

    public function store()
    {
        $post = $this->request->getPost();
        $password = (string) ($post['password'] ?? '');
        if (strlen($password) < 6) {
            return redirect()->back()->withInput()->with('error', 'Password minimal 6 karakter.');
        }

        $data = [
            'username'      => trim((string) ($post['username'] ?? '')),
            'nama'          => trim((string) ($post['nama'] ?? '')),
            'email'         => trim((string) ($post['email'] ?? '')) ?: null,
            'role'          => $post['role'] ?? 'bendahara',
            'status'        => $post['status'] ?? 'aktif',
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ];

        if ($this->model->where('username', $data['username'])->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('error', 'Username sudah digunakan.');
        }

        if (! $this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to(site_url('pengguna'))->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = $this->model->find((int) $id);
        if (! $item) {
            return redirect()->to(site_url('pengguna'))->with('error', 'Data tidak ditemukan.');
        }
        return view('pengguna/form', [
            'title' => 'Edit Pengguna',
            'mode'  => 'edit',
            'item'  => $item,
        ]);
    }

    public function update($id)
    {
        $id   = (int) $id;
        $post = $this->request->getPost();

        $data = [
            'nama'   => trim((string) ($post['nama'] ?? '')),
            'email'  => trim((string) ($post['email'] ?? '')) ?: null,
            'role'   => $post['role'] ?? 'bendahara',
            'status' => $post['status'] ?? 'aktif',
        ];

        if (! $this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        $password = (string) ($post['password'] ?? '');
        if ($password !== '') {
            if (strlen($password) < 6) {
                return redirect()->back()->withInput()->with('error', 'Password minimal 6 karakter.');
            }
            $this->model->setPassword($id, $password);
        }

        return redirect()->to(site_url('pengguna'))->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        $id = (int) $id;
        $u  = current_user();
        if ($u && (int) $u['id'] === $id) {
            return redirect()->to(site_url('pengguna'))->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }
        $this->model->delete($id);
        return redirect()->to(site_url('pengguna'))->with('success', 'Pengguna berhasil dihapus.');
    }
}
