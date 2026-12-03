<?php

use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AdminFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;
    use AuthenticationTesting;

    protected $namespace = null;
    protected $migrate   = true;
    protected $migrateOnce = false;
    protected $refresh   = true;
    protected $seed      = '';

    protected function setUp(): void
    {
        parent::setUp();
        // Ensure routes/filters from app are loaded.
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

    public function testCashierCannotAccessReports(): void
    {
        $cashier = $this->createUser('cashier1', 'cashier1@example.test', 'cashier');

        $result = $this->actingAs($cashier)->get('/reports');

        $result->assertRedirect();
    }

    public function testOwnerCanAccessReports(): void
    {
        $owner = $this->createUser('owner1', 'owner1@example.test', 'owner');

        $result = $this->actingAs($owner)->get('/reports');

        $result->assertStatus(200);
        $result->assertSee('Laporan');
    }

    public function testOwnerCanAccessActivityLogs(): void
    {
        $owner = $this->createUser('owner2', 'owner2@example.test', 'owner');

        $result = $this->actingAs($owner)->get('/activity-logs');

        $result->assertStatus(200);
        $result->assertSee('Activity Log');
    }
}
