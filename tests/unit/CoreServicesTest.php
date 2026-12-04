<?php
namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use App\Services\InventoryService;
use App\Services\WorkOrderService;
use App\Services\InvoiceService;
use App\Services\PaymentService;

class CoreServicesTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    protected $migrate = true;
    protected $namespace = null; // run all migrations including Shield/Settings

    protected function seedMaster(): array
    {
        $db = \Config\Database::connect();
        $db->table('customers')->insert(['name'=>'C1','created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
        $cid = (int)$db->insertID();
        $db->table('vehicles')->insert(['customer_id'=>$cid,'plate_number'=>'B1','created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
        $vid = (int)$db->insertID();
        $db->table('parts')->insert(['name'=>'Oli','sell_price'=>50000,'stock_qty'=>10,'min_stock'=>1,'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
        $pid = (int)$db->insertID();
        $db->table('services')->insert(['name'=>'Service','price'=>100000,'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
        $sid = (int)$db->insertID();
        return compact('cid','vid','pid','sid');
    }

    public function testStockInAndOutAndInsufficient(): void
    {
        $m = $this->seedMaster();
        $inv = new InventoryService();
        $inv->stockIn($m['pid'], 5, ['note'=>'masuk']);
        $part = \Config\Database::connect()->table('parts')->where('id',$m['pid'])->get()->getRow();
        $this->assertSame(15, (int)$part->stock_qty);
        $inv->stockOut($m['pid'], 3, ['note'=>'keluar']);
        $part = \Config\Database::connect()->table('parts')->where('id',$m['pid'])->get()->getRow();
        $this->assertSame(12, (int)$part->stock_qty);
        $this->expectException(\RuntimeException::class);
        $inv->stockOut($m['pid'], 999, ['note'=>'x']);
    }

    public function testInvoiceFromWOOnlyIssuesRemaining(): void
    {
        $m = $this->seedMaster();
        $woSvc = new WorkOrderService();
        $woId = $woSvc->create(['customer_id'=>$m['cid'],'vehicle_id'=>$m['vid'],'work_date'=>date('Y-m-d'),'services'=>[['service_id'=>$m['sid'],'service_name'=>'Service','qty'=>1,'price'=>100000]],'parts'=>[['part_id'=>$m['pid'],'part_name'=>'Oli','qty'=>2,'price'=>50000]]], 1);
        $db = \Config\Database::connect();
        $woPart = $db->table('work_order_parts')->where('work_order_id',$woId)->get()->getRow();
        $invSvcInv = new InventoryService();
        $invSvcInv->stockOutForWorkOrderPart((int)$woPart->id, 1, 1); // issue 1
        $woSvc->updateStatus($woId, 'pending', 1);
        $woSvc->updateStatus($woId, 'completed', 1);
        $invSvc = new InvoiceService();
        $invoiceId = $invSvc->createFromWorkOrder($woId, 1, 'tok1');
        $part = $db->table('parts')->where('id',$m['pid'])->get()->getRow();
        $this->assertSame(8, (int)$part->stock_qty); // 10 -1 issued -1 remaining = 8
        // idempotent
        $invoiceId2 = $invSvc->createFromWorkOrder($woId, 1, 'tok1');
        $this->assertSame($invoiceId, $invoiceId2);
        $part2 = $db->table('parts')->where('id',$m['pid'])->get()->getRow();
        $this->assertSame(8, (int)$part2->stock_qty);
    }

    public function testWalkInWorkOrderCanCompleteAndInvoiceWithoutMasterData(): void
    {
        $m = $this->seedMaster();
        $woSvc = new WorkOrderService();
        $woId = $woSvc->create([
            'customer_name' => 'Budi Walk-in',
            'vehicle_plate' => 'B 9999 ZZ',
            'work_date' => date('Y-m-d'),
            'services' => [['service_id'=>$m['sid'],'service_name'=>'Service','qty'=>1,'price'=>100000]],
            'parts' => [['part_id'=>$m['pid'],'part_name'=>'Oli','qty'=>2,'price'=>50000]],
        ], 1);

        $db = \Config\Database::connect();
        $wo = $db->table('work_orders')->where('id', $woId)->get()->getRow();
        $this->assertNull($wo->customer_id);
        $this->assertNull($wo->vehicle_id);
        $this->assertSame('Budi Walk-in', $wo->customer_name);
        $this->assertSame('B 9999 ZZ', $wo->vehicle_plate);

        $invoiceId = $woSvc->completeAndInvoice($woId, 1, 'walkin-token');
        $invoice = $db->table('invoices')->where('id', $invoiceId)->get()->getRow();
        $this->assertSame('Budi Walk-in', $invoice->customer_name);
        $this->assertSame('B 9999 ZZ', $invoice->vehicle_plate);

        $part = $db->table('parts')->where('id', $m['pid'])->get()->getRow();
        $this->assertSame(8, (int)$part->stock_qty);

        // Idempoten: aksi selesai kedua tidak membuat invoice/stok ganda.
        $again = $woSvc->completeAndInvoice($woId, 1, 'walkin-token-2');
        $this->assertSame($invoiceId, $again);
        $this->assertSame(1, $db->table('invoices')->where('work_order_id', $woId)->countAllResults());
        $this->assertSame(8, (int)$db->table('parts')->where('id', $m['pid'])->get()->getRow()->stock_qty);
    }

    public function testTypedExistingCustomerNameAndPlateLinkToMaster(): void
    {
        $m = $this->seedMaster();
        $woId = (new WorkOrderService())->create([
            'customer_name' => 'C1',
            'vehicle_plate' => 'B1',
            'work_date' => date('Y-m-d'),
            'services' => [],
            'parts' => [],
        ], 1);

        $wo = \Config\Database::connect()->table('work_orders')->where('id', $woId)->get()->getRow();
        $this->assertSame($m['cid'], (int)$wo->customer_id);
        $this->assertSame($m['vid'], (int)$wo->vehicle_id);
        $this->assertSame('C1', $wo->customer_name);
        $this->assertSame('B1', $wo->vehicle_plate);
    }

    public function testPaymentPartialAndOverpayRejected(): void
    {
        $m = $this->seedMaster();
        $woSvc = new WorkOrderService();
        $woId = $woSvc->create(['customer_id'=>$m['cid'],'vehicle_id'=>$m['vid'],'work_date'=>date('Y-m-d'),'services'=>[['service_id'=>$m['sid'],'service_name'=>'Service','qty'=>1,'price'=>100000]],'parts'=>[]], 1);
        $woSvc->updateStatus($woId, 'pending', 1);
        $woSvc->updateStatus($woId, 'completed', 1);
        $invId = (new InvoiceService())->createFromWorkOrder($woId, 1, 'tok2');
        $pay = new PaymentService();
        $pay->create($invId, 40000, 'cash', 1, 'p1');
        $inv = \Config\Database::connect()->table('invoices')->where('id',$invId)->get()->getRow();
        $this->assertSame('partial', $inv->status);
        $this->expectException(\RuntimeException::class);
        $pay->create($invId, 70000, 'cash', 1, 'p2');
    }
}
