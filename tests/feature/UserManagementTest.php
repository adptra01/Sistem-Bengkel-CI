<?php

use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class UserManagementTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;
    use AuthenticationTesting;

    protected $namespace   = null;
    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $seed        = '';

    protected function setUp(): void
    {
        parent::setUp();

        // Shield's UserModel keeps withGroups()/withIdentities() flags on the
        // shared provider instance. Reset services so each test starts clean.
        $this->resetServices();
    }

    private function createUser(string $username, string $email, string $group): User
    {
        $users = auth()->getProvider();
        $user  = new User([
            'username' => $username,
            'email'    => $email,
            'password' => 'Password123!',
        ]);
        $users->save($user);

        $user = $users->findById($users->getInsertID());
        $user->addGroup($group);
        $user->activate();

        return $user;
    }

    public function testOwnerCanListUsers(): void
    {
        $owner = $this->createUser('owner-list', 'owner-list@example.test', 'owner');
        $this->createUser('cashier-list', 'cashier-list@example.test', 'cashier');

        $result = $this->actingAs($owner)->get('/users');

        $result->assertStatus(200);
        $result->assertSee('Manajemen User');
        $result->assertSee('cashier-list');
    }

    public function testCashierCannotAccessUserManagement(): void
    {
        $cashier = $this->createUser('cashier-blocked', 'cashier-blocked@example.test', 'cashier');

        $result = $this->actingAs($cashier)->get('/users');

        $result->assertRedirect();
        $this->assertStringContainsString('/dashboard', (string) $result->getRedirectUrl());
    }

    public function testOwnerCanCreateUser(): void
    {
        $owner = $this->createUser('owner-create', 'owner-create@example.test', 'owner');

        $result = $this->actingAs($owner)->post('/users', [
            'username' => 'newcashier',
            'email'    => 'newcashier@example.test',
            'password' => 'Password123!',
            'group'    => 'cashier',
        ]);

        $result->assertRedirectTo('/users');

        $created = auth()->getProvider()->findByCredentials(['email' => 'newcashier@example.test']);
        $this->assertNotNull($created);
        $this->assertSame('newcashier', $created->username);
        $this->assertTrue($created->inGroup('cashier'));
    }

    public function testOwnerCanUpdateUser(): void
    {
        $owner  = $this->createUser('owner-update', 'owner-update@example.test', 'owner');
        $target = $this->createUser('target-update', 'target-update@example.test', 'cashier');

        $result = $this->actingAs($owner)->post('/users/' . $target->id . '/update', [
            'username' => 'target-renamed',
            'email'    => 'target-renamed@example.test',
            'group'    => 'owner',
            'active'   => '1',
        ]);

        $result->assertRedirectTo('/users');

        $updated = auth()->getProvider()->findById($target->id);
        $this->assertSame('target-renamed', $updated->username);
        $this->assertSame('target-renamed@example.test', $updated->getEmail());
        $this->assertTrue($updated->inGroup('owner'));
    }

    public function testOwnerCanDeactivateAndReactivateUser(): void
    {
        $owner  = $this->createUser('owner-active', 'owner-active@example.test', 'owner');
        $target = $this->createUser('target-active', 'target-active@example.test', 'cashier');

        $this->actingAs($owner)->post('/users/' . $target->id . '/update', [
            'username' => 'target-active',
            'email'    => 'target-active@example.test',
            'group'    => 'cashier',
            'active'   => '0',
        ])->assertRedirectTo('/users');

        $banned = auth()->getProvider()->findById($target->id);
        $this->assertTrue($banned->isBanned());
        $this->assertSame('Akun dinonaktifkan oleh Owner.', $banned->getBanMessage());

        $this->actingAs($owner)->post('/users/' . $target->id . '/update', [
            'username' => 'target-active',
            'email'    => 'target-active@example.test',
            'group'    => 'cashier',
            'active'   => '1',
        ])->assertRedirectTo('/users');

        $active = auth()->getProvider()->findById($target->id);
        $this->assertFalse($active->isBanned());
        $this->assertNull($active->getBanMessage());
    }

    public function testOwnerCannotDeleteThemselves(): void
    {
        $owner = $this->createUser('owner-self', 'owner-self@example.test', 'owner');

        $result = $this->actingAs($owner)->post('/users/' . $owner->id . '/delete');

        $result->assertRedirectTo('/users');
        $result->assertSessionHas('error');

        $this->assertNotNull(auth()->getProvider()->findById($owner->id));
    }

    public function testOwnerCanDeleteAnotherUser(): void
    {
        $owner  = $this->createUser('owner-delete', 'owner-delete@example.test', 'owner');
        $target = $this->createUser('target-delete', 'target-delete@example.test', 'cashier');

        $result = $this->actingAs($owner)->post('/users/' . $target->id . '/delete');

        $result->assertRedirectTo('/users');
        $this->assertNull(auth()->getProvider()->findById($target->id));
    }

    public function testUserCanUpdateOwnUsername(): void
    {
        $cashier = $this->createUser('cashier-profile', 'cashier-profile@example.test', 'cashier');

        $result = $this->actingAs($cashier)->post('/profile', [
            'username' => 'cashier-renamed',
            'email'    => 'cashier-profile@example.test',
        ]);

        $result->assertRedirectTo('/profile');

        $updated = auth()->getProvider()->findById($cashier->id);
        $this->assertSame('cashier-renamed', $updated->username);
    }

    public function testProfileEmailChangeRequiresCurrentPassword(): void
    {
        $cashier = $this->createUser('cashier-email', 'cashier-email@example.test', 'cashier');

        $result = $this->actingAs($cashier)->post('/profile', [
            'username' => 'cashier-email',
            'email'    => 'cashier-new@example.test',
        ]);

        $result->assertRedirect();
        $result->assertSessionHas('error');

        $unchanged = auth()->getProvider()->findById($cashier->id);
        $this->assertSame('cashier-email@example.test', $unchanged->getEmail());
    }

    public function testProfileEmailChangeSucceedsWithCurrentPassword(): void
    {
        $cashier = $this->createUser('cashier-email2', 'cashier-email2@example.test', 'cashier');

        $result = $this->actingAs($cashier)->post('/profile', [
            'username'         => 'cashier-email2',
            'email'            => 'cashier-email2-new@example.test',
            'current_password' => 'Password123!',
        ]);

        $result->assertRedirectTo('/profile');

        $updated = auth()->getProvider()->findById($cashier->id);
        $this->assertSame('cashier-email2-new@example.test', $updated->getEmail());
    }
}
