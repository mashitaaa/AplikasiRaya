<?php

namespace App\Controllers;

use App\Filters\AuthFilter;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if ($u = $this->user()) {
            return redirect()->to(AuthFilter::home($u['role']));
        }

        return view('auth/login', ['title' => 'Masuk | Raya']);
    }

    public function attempt()
    {
        $rules = ['email' => 'required|valid_email', 'password' => 'required'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $user = model(UserModel::class)->where('email', strtolower((string) $this->request->getPost('email')))->first();
        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi salah.');
        }
        if (! $user['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda dinonaktifkan. Hubungi admin.');
        }
        session()->regenerate();
        session()->set('user', ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'phone' => $user['phone'], 'role' => $user['role']]);

        $target = session('redirect_after_login') ?: AuthFilter::home($user['role']);
        session()->remove('redirect_after_login');

        return redirect()->to($target)->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function register()
    {
        return view('auth/register', ['title' => 'Daftar | Raya']);
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'phone'    => 'required|numeric|min_length[10]|max_length[15]',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = [
            'email'            => ['is_unique' => 'Email sudah terdaftar.'],
            'password_confirm' => ['matches' => 'Konfirmasi kata sandi tidak sama.'],
        ];
        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        model(UserModel::class)->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => strtolower((string) $this->request->getPost('email')),
            'phone'    => $this->request->getPost('phone'),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer',
        ]);

        return redirect()->to('/login')->with('success', 'Pendaftaran berhasil. Silakan masuk.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }
}
