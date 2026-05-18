<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (is_logged_in()) {
            return redirect()->to(site_url('dashboard'));
        }
        return view('auth/login', ['title' => 'Login']);
    }

    public function attempt()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $userModel = new UserModel();
        $user = $userModel->verifyPassword($username, $password);

        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        $userModel->touchLastLogin((int) $user['id']);

        session()->regenerate();
        session()->set('user', [
            'id'       => (int) $user['id'],
            'username' => $user['username'],
            'nama'     => $user['nama'],
            'email'    => $user['email'],
            'role'     => $user['role'],
        ]);

        $redirect = session('redirect_url') ?: site_url('dashboard');
        session()->remove('redirect_url');

        return redirect()->to($redirect)->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'))->with('success', 'Anda telah logout.');
    }
}
