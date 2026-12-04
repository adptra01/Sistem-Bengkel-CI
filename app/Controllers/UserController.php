<?php

namespace App\Controllers;

use App\Services\ActivityLogService;
use CodeIgniter\Shield\Entities\User;

class UserController extends BaseController
{
    public function index()
    {
        if (! auth()->user()?->inGroup('owner')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $users = auth()->getProvider()
            ->withIdentities()
            ->withGroups()
            ->findAll();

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
            $user->activate();

            (new ActivityLogService())->log(
                'user.create',
                'user',
                (int) $id,
                'Membuat user ' . $username,
                null,
                ['username' => $username, 'email' => $email, 'group' => $group]
            );
        } catch (\Throwable $e) {
            log_message('error', 'User create failed: {msg}', ['msg' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Gagal membuat user.');
        }

        return redirect()->to('/users')->with('message', 'User berhasil dibuat.');
    }

    public function edit($id = null)
    {
        if (! auth()->user()?->inGroup('owner')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $user = auth()->getProvider()->findById((int) $id);
        if ($user === null) {
            return redirect()->to('/users')->with('error', 'User tidak ditemukan.');
        }

        return view('users/edit', [
            'title' => 'Edit User',
            'user'  => $user,
            'email' => $this->safeEmail($user),
            'groups' => $this->safeGroups($user),
        ]);
    }

    public function update($id = null)
    {
        if (! auth()->user()?->inGroup('owner')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $id = (int) $id;
        $users = auth()->getProvider();
        $user = $users->findById($id);

        if ($user === null) {
            return redirect()->to('/users')->with('error', 'User tidak ditemukan.');
        }

        $rules = [
            'username' => "required|alpha_numeric_punct|min_length[3]|max_length[30]|is_unique[users.username,id,{$id}]",
            'email'    => "required|valid_email|max_length[254]|is_unique[auth_identities.secret,user_id,{$id}]",
            'group'    => 'required|in_list[owner,cashier]',
            'password' => 'permit_empty|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $isSelf = $id === (int) auth()->id();
        $group  = (string) $this->request->getPost('group');

        if ($isSelf && $group !== 'owner') {
            return redirect()->back()->withInput()->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');
        $active   = $isSelf ? true : (bool) $this->request->getPost('active');

        $old = [
            'username' => $user->username,
            'email'    => $this->safeEmail($user),
            'groups'   => $this->safeGroups($user),
            'active'   => ! $user->isBanned(),
        ];

        try {
            $user->username = $username;
            $user->active   = 1;

            // Shield blocks banned users at login and logs out existing
            // sessions, so map "nonaktif" onto the ban status.
            $user->status         = $active ? null : 'banned';
            $user->status_message = $active ? null : 'Akun dinonaktifkan oleh Owner.';

            $user->setEmail($email);

            if ($password !== '') {
                $user->setPassword($password);
            }

            $users->save($user);
            $user->syncGroups($group);

            (new ActivityLogService())->log(
                'user.update',
                'user',
                $id,
                'Memperbarui user ' . $username,
                $old,
                ['username' => $username, 'email' => $email, 'groups' => [$group], 'active' => $active]
            );
        } catch (\Throwable $e) {
            log_message('error', 'User update failed: {msg}', ['msg' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui user.');
        }

        return redirect()->to('/users')->with('message', 'User berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        if (! auth()->user()?->inGroup('owner')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $id = (int) $id;
        $users = auth()->getProvider();
        $user = $users->findById($id);

        if ($user === null) {
            return redirect()->to('/users')->with('error', 'User tidak ditemukan.');
        }

        if ($id === (int) auth()->id()) {
            return redirect()->to('/users')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if (in_array('owner', $this->safeGroups($user), true) && $this->ownerCount() <= 1) {
            return redirect()->to('/users')->with('error', 'Owner terakhir tidak dapat dihapus.');
        }

        try {
            $users->delete($id);

            (new ActivityLogService())->log(
                'user.delete',
                'user',
                $id,
                'Menghapus user ' . ($user->username ?? $id),
                ['username' => $user->username, 'email' => $this->safeEmail($user)],
                null
            );
        } catch (\Throwable $e) {
            log_message('error', 'User delete failed: {msg}', ['msg' => $e->getMessage()]);
            return redirect()->to('/users')->with('error', 'Gagal menghapus user.');
        }

        return redirect()->to('/users')->with('message', 'User berhasil dihapus.');
    }

    protected function safeEmail(User $user): string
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
    protected function safeGroups(User $user): array
    {
        try {
            return array_values($user->getGroups() ?? []);
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function ownerCount(): int
    {
        $owners = auth()->getProvider()
            ->withGroups()
            ->findAll();

        $count = 0;
        foreach ($owners as $owner) {
            if (in_array('owner', $this->safeGroups($owner), true)) {
                $count++;
            }
        }

        return $count;
    }
}
