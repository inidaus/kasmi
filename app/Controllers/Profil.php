<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profil extends BaseController
{
    protected UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index()
    {
        $u = current_user();
        $item = $this->model->find((int) $u['id']);
        return view('profil/index', [
            'title' => 'Profil Saya',
            'item'  => $item,
        ]);
    }

    public function update()
    {
        $u = current_user();
        $id = (int) $u['id'];

        $data = [
            'nama'  => trim((string) $this->request->getPost('nama')),
            'email' => trim((string) $this->request->getPost('email')) ?: null,
        ];

        if (! $this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        $user = $this->model->find($id);
        session()->set('user', [
            'id'       => (int) $user['id'],
            'username' => $user['username'],
            'nama'     => $user['nama'],
            'email'    => $user['email'],
            'role'     => $user['role'],
        ]);

        return redirect()->to(site_url('profil'))->with('success', 'Profil berhasil diperbarui.');
    }

    public function ubahPassword()
    {
        $u = current_user();
        $id = (int) $u['id'];

        $current = (string) $this->request->getPost('password_lama');
        $baru    = (string) $this->request->getPost('password_baru');
        $ulang   = (string) $this->request->getPost('password_ulang');

        $row = $this->model->find($id);
        if (! $row || ! password_verify($current, $row['password_hash'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }
        if (strlen($baru) < 6) {
            return redirect()->back()->with('error', 'Password baru minimal 6 karakter.');
        }
        if ($baru !== $ulang) {
            return redirect()->back()->with('error', 'Konfirmasi password tidak cocok.');
        }

        $this->model->setPassword($id, $baru);
        return redirect()->to(site_url('profil'))->with('success', 'Password berhasil diubah.');
    }
}
