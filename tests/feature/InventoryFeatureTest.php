<?php

namespace Tests\Feature;

use App\Models\PartModel;
use App\Models\SupplierModel;
use App\Services\InventoryService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use RuntimeException;

final class InventoryFeatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = null; // migrate all namespaces (App + Shield) for feature smoke
    protected $migrate = true;
    protected $migrateOnce = false;
    protected $refresh = true;
    protected $seed = '';

    private function createPart(array $overrides = []): object
    {
        $model = new PartModel();
        $id = $model->insert(array_merge([
            'name'       => 'Oli Mesin',
            'sku'        => 'OIL-001',
            'sell_price' => 50000,
            'stock_qty'  => 0,
            'min_stock'  => 2,
        ], $overrides), true);

        return $model->find($id);
    }

    private function createSupplier(array $overrides = []): object
    {
        $model = new SupplierModel();
        $id = $model->insert(array_merge([
            'name'  => 'Supplier A',
            'phone' => '08123456789',
        ], $overrides), true);

        return $model->find($id);
    }

    public function testStockInIncreasesPartStockAndCreatesLedger(): void
    {
        $part = $this->createPart(['stock_qty' => 5]);
        $supplier = $this->createSupplier();
        $service = new InventoryService();

        $txId = $service->stockIn((int) $part->id, 3, [
            'supplier_id'      => (int) $supplier->id,
            'note'             => 'Penerimaan barang',
            'transaction_date' => '2026-12-03 10:00:00',
            'created_by'       => 1,
        ]);

        $this->assertGreaterThan(0, $txId);

        $updatedPart = (new PartModel())->find($part->id);
        $this->assertSame(8, (int) $updatedPart->stock_qty);

        $db = \Config\Database::connect();
        $tx = $db->table('inventory_transactions')->where('id', $txId)->get()->getRow();
        $this->assertNotNull($tx);
        $this->assertSame((int) $part->id, (int) $tx->part_id);
        $this->assertSame('IN', $tx->type);
        $this->assertSame(3, (int) $tx->qty);
        $this->assertSame(8, (int) $tx->stock_after);
        $this->assertSame((int) $supplier->id, (int) $tx->supplier_id);
        $this->assertSame('Penerimaan barang', $tx->note);
    }

    public function testStockOutViaServiceRejectsInsufficientStock(): void
    {
        $part = $this->createPart(['stock_qty' => 2]);
        $service = new InventoryService();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Stok tidak mencukupi');

        try {
            $service->stockOut((int) $part->id, 5, [
                'note'       => 'Test out',
                'created_by' => 1,
            ]);
        } finally {
            $updatedPart = (new PartModel())->find($part->id);
            $this->assertSame(2, (int) $updatedPart->stock_qty);
            $db = \Config\Database::connect();
            $count = $db->table('inventory_transactions')->where('part_id', $part->id)->countAllResults();
            $this->assertSame(0, $count);
        }
    }

    public function testAdjustRequiresNote(): void
    {
        $part = $this->createPart(['stock_qty' => 10]);
        $service = new InventoryService();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Alasan penyesuaian stok wajib diisi');

        try {
            $service->adjustStock((int) $part->id, -2, [
                'note'       => '   ',
                'created_by' => 1,
            ]);
        } finally {
            $updatedPart = (new PartModel())->find($part->id);
            $this->assertSame(10, (int) $updatedPart->stock_qty);
            $db = \Config\Database::connect();
            $count = $db->table('inventory_transactions')->where('part_id', $part->id)->countAllResults();
            $this->assertSame(0, $count);
        }
    }

    public function testInventoryIndexRouteRequiresAuthentication(): void
    {
        if (function_exists('auth')) {
            try { auth()->logout(); } catch (\Throwable $e) {}
        }
        service('session')->destroy();
        $result = $this->get('/inventory');
        $this->assertTrue($result->isRedirect() || $result->response()->getStatusCode() === 401, 'Status: '.$result->response()->getStatusCode().' Body: '.substr($result->getBody(),0,200));
    }
}
