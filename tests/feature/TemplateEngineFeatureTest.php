<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;

final class TemplateEngineFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace   = null;
    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $seed        = '';

    public function testBladeTemplateRenders(): void
    {
        $result = $this->get('/blade');

        $result->assertStatus(200);
        $result->assertSee('Blade Template Engine');
        $result->assertSee('Halo, Blade!');
        $result->assertSee('Halaman ini dirender lewat engine Blade.');
        $result->assertSee('Kondisi Blade: aktif.');
        $result->assertSee('Kereta');
    }

    public function testEloquentModelCanPersistAndQuery(): void
    {
        $dbFile = (string) tempnam(sys_get_temp_dir(), 'blade_eloquents');
        $capsule = \App\Libraries\Eloquent::boot([
            'driver'   => 'sqlite',
            'database' => $dbFile,
        ]);

        $schema = $capsule->schema();
        $schema->create('customers', static function ($table): void {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->timestamps();
        });

        $customer = \App\Models\Eloquent\Customer::create([
            'name'  => 'Budi',
            'phone' => '0812',
        ]);

        $this->assertSame('Budi', (string) $customer->name);
        $this->assertNotNull($customer->id);

        $found = \App\Models\Eloquent\Customer::find($customer->id);
        $this->assertNotNull($found);
        $this->assertSame('Budi', (string) $found->name);

        $schema->drop('customers');
        @unlink($dbFile);
    }
}
