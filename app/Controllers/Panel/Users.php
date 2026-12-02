<?php

namespace App\Controllers\Panel;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    public function index()
    {
        $m = model(UserModel::class)->select('users.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id = users.id) AS orders')->orderBy('role')->orderBy('name');
        if ($r = $this->request->getGet('role')) {
            $m->where('role', $r);
        }

        return view('panel/users', ['title' => 'Pengguna', 'users' => $m->findAll(), 'role' => $r]);
    }

    public function save(?int $id = null)
    {
        $rules = [
            'name'  => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email,id,' . ($id ?? 0) . ']',
            'role'  => 'required|in_list[customer,organizer,admin,officer]',
            'password' => $id ? 'permit_empty|min_length[8]' : 'required|min_length[8]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'name' => $this->request->getPost('name'), 'email' => strtolower((string) $this->request->getPost('email')),
            'phone' => $this->request->getPost('phone'), 'role' => $this->request->getPost('role'),
        ];
        if ($pw = $this->request->getPost('password')) {
            $data['password'] = password_hash((string) $pw, PASSWORD_DEFAULT);
        }
        $id ? model(UserModel::class)->update($id, $data) : model(UserModel::class)->insert($data + ['is_active' => 1]);

        return redirect()->to('/panel/users')->with('success', 'Data pengguna disimpan.');
    }

    public function toggle(int $id)
    {
        if ($id === (int) $this->user()['id']) {
            return redirect()->back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }
        $u = model(UserModel::class)->find($id);
        model(UserModel::class)->update($id, ['is_active' => $u['is_active'] ? 0 : 1]);

        return redirect()->back()->with('success', 'Status akun diperbarui.');
    }
}
