<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Services\WorkOrderService;
use App\Services\InvoiceService;
use App\Services\PaymentService;

class DemoTransactionSeeder extends Seeder
{
    public function run()
    {
        $db = $this->db;
        if ($db->table('work_orders')->countAllResults() > 0) return;

        $customer = $db->table('customers')->get()->getFirstRow();
        $vehicle = $db->table('vehicles')->where('customer_id', $customer->id ?? 0)->get()->getFirstRow();
        $part = $db->table('parts')->get()->getFirstRow();
        $service = $db->table('services')->get()->getFirstRow();
        $owner = $db->table('users')->where('username','owner')->get()->getFirstRow();
        $userId = $owner->id ?? 1;
        if (! $customer || ! $vehicle || ! $part || ! $service) return;

        $woSvc = new WorkOrderService();
        $woId = $woSvc->create([
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'work_date' => date('Y-m-d'),
            'notes' => 'Seeder demo WO',
            'services' => [['service_id'=>$service->id,'service_name'=>$service->name,'qty'=>1,'price'=>$service->price]],
            'parts' => [['part_id'=>$part->id,'part_name'=>$part->name,'qty'=>1,'price'=>$part->sell_price]],
        ], (int)$userId);
        $woSvc->updateStatus($woId, 'pending', (int)$userId);
        $woSvc->updateStatus($woId, 'completed', (int)$userId);

        $invSvc = new InvoiceService();
        $invoiceId = $invSvc->createFromWorkOrder($woId, (int)$userId, 'seed-inv-1');

        $paySvc = new PaymentService();
        $inv = $db->table('invoices')->where('id',$invoiceId)->get()->getRow();
        $paySvc->create($invoiceId, (float)$inv->total, 'cash', (int)$userId, 'seed-pay-1', 'Pembayaran lunas seeder');
    }
}
