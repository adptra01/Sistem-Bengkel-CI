<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Entities\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = auth()->getProvider();
        $seedUsers = [
            ['username' => 'owner', 'email' => 'owner@testing.com', 'password' => 'password', 'group' => 'owner'],
            ['username' => 'admin', 'email' => 'admin@testing.com', 'password' => 'password', 'group' => 'owner'],
            ['username' => 'cashier', 'email' => 'cashier@testing.com', 'password' => 'password', 'group' => 'cashier'],
        ];
        foreach ($seedUsers as $u) {
            $existing = $users->findByCredentials(['email' => $u['email']]);
            if (! $existing) {
                // try by username to avoid unique conflict
                $byUsername = $users->where('username', $u['username'])->first();
                if ($byUsername) {
                    $existing = $byUsername;
                    $existing->email = $u['email'];
                    $existing->password = $u['password'];
                    $users->save($existing);
                }
            }
            if (! $existing) {
                $user = new User(['username' => $u['username'], 'email' => $u['email'], 'password' => $u['password']]);
                $users->save($user);
                $user = $users->findById($users->getInsertID());
            } else {
                $user = $existing;
            }
            if ($user && ! $user->inGroup($u['group'])) {
                $user->syncGroups($u['group']); // ensure requested group
            }
        }
    }
}
