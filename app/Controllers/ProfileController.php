<?php

namespace App\Controllers;

use App\Services\ActivityLogService;

class ProfileController extends BaseController
{
    public function edit()
    {
        $user = auth()->user();
        if ($user === null) {
            return redirect()->to('/login');
        }

        return view('profile/edit', [
            'title' => 'Profil Saya',
            'user'  => $user,
            'email' => $this->safeEmail($user),
            'groups' => $this->safeGroups($user),
        ]);
    }

    public function update()
    {
        $user = auth()->user();
        if ($user === null) {
            return redirect()->to('/login');
        }

        $id = (int) $user->id;

        $rules = [
            'username'         => "required|alpha_numeric_punct|min_length[3]|max_length[30]|is_unique[users.username,id,{$id}]",
            'email'            => "required|valid_email|max_length[254]|is_unique[auth_identities.secret,user_id,{$id}]",
            'current_password' => 'permit_empty',
            'password'         => 'permit_empty|min_length[8]',
            'password_confirm' => 'permit_empty|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));
        $email    = trim((string) $this->request->getPost('email'));
        $current  = (string) $this->request->getPost('current_password');
        $password = (string) $this->request->getPost('password');

        $oldEmail = $this->safeEmail($user);
        $emailChanged = strcasecmp($email, $oldEmail) !== 0;
        $needsPassword = $password !== '' || $emailChanged;

        if ($needsPassword) {
            if ($current === '') {
                return redirect()->back()->withInput()->with('error', 'Masukkan password saat ini untuk mengubah email atau password.');
            }

            $result = auth()->check(['email' => $oldEmail, 'password' => $current]);
            if (! $result->isOK()) {
                return redirect()->back()->withInput()->with('error', 'Password saat ini tidak sesuai.');
            }
        }

        $old = ['username' => $user->username, 'email' => $oldEmail];

        try {
            $user->username = $username;
            $user->setEmail($email);

            if ($password !== '') {
                $user->setPassword($password);
            }

            auth()->getProvider()->save($user);

            (new ActivityLogService())->log(
                'user.profile',
                'user',
                $id,
                'Memperbarui profil sendiri',
                $old,
                ['username' => $username, 'email' => $email, 'password_changed' => $password !== '']
            );
        } catch (\Throwable $e) {
            log_message('error', 'Profile update failed: {msg}', ['msg' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui profil.');
        }

        return redirect()->to('/profile')->with('message', 'Profil berhasil diperbarui.');
    }

    protected function safeEmail($user): string
    {
        try {
            return (string) ($user->getEmail() ?? '');
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * @return list<string>
     */
    protected function safeGroups($user): array
    {
        try {
            return array_values($user->getGroups() ?? []);
        } catch (\Throwable $e) {
            return [];
        }
    }
}
