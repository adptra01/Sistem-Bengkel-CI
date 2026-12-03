<?php

namespace Tests\Feature;

use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class MasterDataTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;
    use AuthenticationTesting;

    protected $namespace = null;
    protected $refresh   = true;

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

        return $user;
    }

    public function testOwnerCanCreateCustomer(): void
    {
        $owner = $this->createUser('owner1', 'owner1@example.com', 'owner');

        $result = $this->actingAs($owner)
            ->post('/customers', [
                'name'  => 'Budi Santoso',
                'phone' => '08123456789',
            ]);

        $result->assertRedirectTo('/customers');
        $this->seeInDatabase('customers', [
            'name'  => 'Budi Santoso',
            'phone' => '08123456789',
        ]);
    }

    public function testCashierCannotDeleteCustomer(): void
    {
        $owner   = $this->createUser('owner2', 'owner2@example.com', 'owner');
        $cashier = $this->createUser('cashier1', 'cashier1@example.com', 'cashier');

        // Create a customer as owner.
        $this->actingAs($owner)->post('/customers', [
            'name'  => 'Pelanggan Hapus',
            'phone' => '0800000000',
        ]);
        $row = $this->grabFromDatabase('customers', 'id', ['name' => 'Pelanggan Hapus']);

        $result = $this->actingAs($cashier)->post('/customers/' . $row . '/delete');
        $result->assertRedirectTo('/customers');
        $result->assertSessionHas('error');

        // Record should still exist (not soft-deleted).
        $this->seeInDatabase('customers', [
            'id'         => $row,
            'name'       => 'Pelanggan Hapus',
            'deleted_at' => null,
        ]);
    }

    public function testValidationErrorOnMissingName(): void
    {
        $owner = $this->createUser('owner3', 'owner3@example.com', 'owner');

        $result = $this->actingAs($owner)
            ->post('/customers', [
                'name'  => '',
                'phone' => '08123',
            ]);

        $result->assertRedirect();
        $result->assertSessionHas('errors');
        $this->dontSeeInDatabase('customers', ['phone' => '08123']);
    }

    public function testPartIndexLoadsForLoggedInUser(): void
    {
        $cashier = $this->createUser('cashier2', 'cashier2@example.com', 'cashier');

        $result = $this->actingAs($cashier)->get('/parts');

        $result->assertStatus(200);
        $result->assertSee('Sparepart');
    }
}
