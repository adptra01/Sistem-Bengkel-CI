<?php

namespace App\Controllers;

use CodeIgniter\Shield\Entities\User;

class UserController extends BaseController
{
    public function index()
    {
        if (! auth()->user()?->inGroup('owner')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $users = auth()->getProvider()->findAll();

        return view('users/index', [
            'title' => 'Manajemen User',
            'users' => $users,
        ]);
    }

    public function new()
    {
        if (! auth()->user()?->inGroup('owner')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        return view('users/new', [
            'title' => 'Tambah User',
        ]);
    }

    public function create()
    {
        if (! auth()->user()?->inGroup('owner')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'username' => 'required|alpha_numeric_punct|min_length[3]|max_length[30]|is_unique[users.username]',
            'email'    => 'required|valid_email|max_length[254]|is_unique[auth_identities.secret]',
            'password' => 'required|min_length[8]',
            'group'    => 'required|in_list[owner,cashier]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');
        $group    = (string) $this->request->getPost('group');

        $users = auth()->getProvider();

        try {
            $user = new User([
                'username' => $username,
                'email'    => $email,
                'password' => $password,
            ]);

            $users->save($user);
            $id = $users->getInsertID();
            $user = $users->findById($id);

            if ($user === null) {
                return redirect()->back()->withInput()->with('error', 'Gagal membuat user.');
            }

            $user->addGroup($group);
        } catch (\Throwable $e) {
            log_message('error', 'User create failed: {msg}', ['msg' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Gagal membuat user.');
        }

        return redirect()->to('/users')->with('message', 'User berhasil dibuat.');
    }
}
