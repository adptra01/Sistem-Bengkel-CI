<?php
namespace App\Services;

use Config\Database;
use RuntimeException;

class InvoiceService
{
    protected DocumentService $docs;
    protected ActivityLogService $activity;
    protected InventoryService $inventory;

    public function __construct(?DocumentService $docs = null, ?ActivityLogService $activity = null, ?InventoryService $inventory = null)
    {
        $this->docs = $docs ?? new DocumentService();
        $this->activity = $activity ?? new ActivityLogService();
        $this->inventory = $inventory ?? new InventoryService($this->activity);
    }

    /**
     * Finalize invoice from WO. Idempotent by work_order_id and request_token.
     */
    public function createFromWorkOrder(int $workOrderId, int $userId, ?string $requestToken = null, array $extraParts = [], array $extraServices = []): int
    {
        $db = Database::connect();
        $db->transBegin();
        try {
            if ($requestToken) {
                $existing = $db->table('invoices')->where('request_token', $requestToken)->get()->getRow();
                if ($existing) { $db->transRollback(); return (int)$existing->id; }
            }
            $wo = $db->table('work_orders')->where('id', $workOrderId)->get()->getRow();
            if (! $wo) throw new RuntimeException('Work order tidak ditemukan.');
            if ($wo->status !== 'completed') throw new RuntimeException('WO harus completed sebelum difakturkan.');
            $existingInv = $db->table('invoices')->where('work_order_id', $workOrderId)->get()->getRow();
            if ($existingInv) { $db->transRollback(); return (int)$existingInv->id; }

            $customerName = trim((string)($wo->customer_name ?? ''));
            if ($customerName === '' && ! empty($wo->customer_id)) {
                $customer = $db->table('customers')->where('id', (int)$wo->customer_id)->get()->getRow();
                $customerName = (string)($customer->name ?? '');
            }
            $vehiclePlate = trim((string)($wo->vehicle_plate ?? ''));
            if ($vehiclePlate === '' && ! empty($wo->vehicle_id)) {
                $vehicle = $db->table('vehicles')->where('id', (int)$wo->vehicle_id)->get()->getRow();
                $vehiclePlate = (string)($vehicle->plate_number ?? '');
            }

            $invNo = $this->docs->nextNumber('INV', $db, date('Y-m-d'));
            $db->table('invoices')->insert([
                'invoice_number' => $invNo,
                'work_order_id' => $workOrderId,
                'customer_id' => $wo->customer_id !== null ? (int)$wo->customer_id : null,
                'vehicle_id' => $wo->vehicle_id !== null ? (int)$wo->vehicle_id : null,
                'customer_name' => $customerName !== '' ? $customerName : null,
                'vehicle_plate' => $vehiclePlate !== '' ? $vehiclePlate : null,
                'invoice_date' => date('Y-m-d'),
                'subtotal' => 0,
                'total' => 0,
                'paid_amount' => 0,
                'status' => 'unpaid',
                'request_token' => $requestToken,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $invoiceId = (int)$db->insertID();

            $total = 0.0;
            // services
            $services = $db->table('work_order_services')->where('work_order_id', $workOrderId)->get()->getResult();
            foreach ($services as $s) {
                $subtotal = (float)$s->qty * (float)$s->price;
                $db->table('invoice_items')->insert([
                    'invoice_id'=>$invoiceId,'item_type'=>'service','item_id'=>$s->service_id,
                    'name'=>$s->service_name,'qty'=>$s->qty,'price'=>$s->price,'subtotal'=>$subtotal,
                    'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')
                ]);
                $total += $subtotal;
            }
            foreach ($extraServices as $s) {
                $name = trim((string)($s['name'] ?? $s['service_name'] ?? ''));
                $qty = (float)($s['qty'] ?? 1); $price = (float)($s['price'] ?? 0);
                if ($name===''||$qty<=0) continue;
                $subtotal = $qty*$price;
                $db->table('invoice_items')->insert([
                    'invoice_id'=>$invoiceId,'item_type'=>'service','item_id'=>$s['service_id'] ?? null,
                    'name'=>$name,'qty'=>$qty,'price'=>$price,'subtotal'=>$subtotal,
                    'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')
                ]);
                $total += $subtotal;
            }
            // parts - issue remaining, then invoice all WO parts
            $parts = $db->table('work_order_parts')->where('work_order_id', $workOrderId)->get()->getResult();
            foreach ($parts as $p) {
                $remaining = (int)$p->qty - (int)$p->qty_issued;
                if ($remaining > 0) {
                    $this->inventory->stockOutForWorkOrderPart((int)$p->id, $remaining, $userId, $db);
                    // refresh issued
                }
                $subtotal = (float)$p->qty * (float)$p->price;
                $db->table('invoice_items')->insert([
                    'invoice_id'=>$invoiceId,'item_type'=>'part','item_id'=>$p->part_id,
                    'name'=>$p->part_name,'qty'=>$p->qty,'price'=>$p->price,'subtotal'=>$subtotal,
                    'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')
                ]);
                $total += $subtotal;
            }
            foreach ($extraParts as $p) {
                $partId = (int)($p['part_id'] ?? 0);
                $qty = (int)($p['qty'] ?? 0);
                $price = (float)($p['price'] ?? 0);
                $name = trim((string)($p['name'] ?? $p['part_name'] ?? ''));
                if ($partId>0 && $name==='') { $pr=$db->table('parts')->where('id',$partId)->get()->getRow(); $name=$pr->name??'Part'; if($price<=0&&$pr)$price=(float)$pr->sell_price; }
                if ($name===''||$qty<=0) continue;
                if ($partId>0) {
                    $this->inventory->stockOut($partId, $qty, ['reference_type'=>'invoice','reference_id'=>$invoiceId,'note'=>'Part tambahan invoice '.$invNo,'created_by'=>$userId], $db);
                }
                $subtotal = $qty*$price;
                $db->table('invoice_items')->insert([
                    'invoice_id'=>$invoiceId,'item_type'=>'part','item_id'=>$partId?:null,
                    'name'=>$name,'qty'=>$qty,'price'=>$price,'subtotal'=>$subtotal,
                    'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')
                ]);
                $total += $subtotal;
            }

            $db->table('invoices')->where('id',$invoiceId)->update(['subtotal'=>$total,'total'=>$total,'updated_at'=>date('Y-m-d H:i:s')]);
            $db->table('work_orders')->where('id',$workOrderId)->update(['status'=>'invoiced','invoiced_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
            $this->activity->log('invoice.create','invoice',$invoiceId,'Invoice dibuat '.$invNo,null,['total'=>$total,'work_order_id'=>$workOrderId],$userId);
            $db->transCommit();
            return $invoiceId;
        } catch (\Throwable $e) {
            if ($db->transDepth > 0) $db->transRollback();
            throw $e;
        }
    }

    public function createManual(array $data, int $userId, ?string $requestToken = null): int
    {
        $db = Database::connect();
        $db->transBegin();
        try {
            if ($requestToken) {
                $existing = $db->table('invoices')->where('request_token', $requestToken)->get()->getRow();
                if ($existing) { $db->transRollback(); return (int)$existing->id; }
            }
            $invNo = $this->docs->nextNumber('INV', $db, date('Y-m-d'));
            $db->table('invoices')->insert([
                'invoice_number'=>$invNo,'work_order_id'=>null,'customer_id'=>!empty($data['customer_id']) ? (int)$data['customer_id'] : null,'vehicle_id'=>!empty($data['vehicle_id']) ? (int)$data['vehicle_id'] : null,
                'invoice_date'=>$data['invoice_date'] ?? date('Y-m-d'),'subtotal'=>0,'total'=>0,'paid_amount'=>0,'status'=>'unpaid',
                'notes'=>$data['notes'] ?? null,'request_token'=>$requestToken,'created_by'=>$userId,
                'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')
            ]);
            $invoiceId = (int)$db->insertID();
            $total = 0.0;
            foreach (($data['items'] ?? []) as $it) {
                $type = $it['item_type'] ?? 'service';
                $name = trim((string)($it['name'] ?? ''));
                $qty = (float)($it['qty'] ?? 0);
                $price = (float)($it['price'] ?? 0);
                $itemId = isset($it['item_id']) ? (int)$it['item_id'] : null;
                if ($name===''||$qty<=0) continue;
                if ($type==='part' && $itemId) {
                    $this->inventory->stockOut($itemId, (int)$qty, ['reference_type'=>'invoice','reference_id'=>$invoiceId,'note'=>'Invoice manual '.$invNo,'created_by'=>$userId], $db);
                }
                $subtotal = $qty*$price; $total += $subtotal;
                $db->table('invoice_items')->insert([
                    'invoice_id'=>$invoiceId,'item_type'=>$type,'item_id'=>$itemId,'name'=>$name,'qty'=>$qty,'price'=>$price,'subtotal'=>$subtotal,
                    'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')
                ]);
            }
            $db->table('invoices')->where('id',$invoiceId)->update(['subtotal'=>$total,'total'=>$total,'updated_at'=>date('Y-m-d H:i:s')]);
            $this->activity->log('invoice.create','invoice',$invoiceId,'Invoice manual dibuat '.$invNo,null,['total'=>$total],$userId);
            $db->transCommit();
            return $invoiceId;
        } catch (\Throwable $e) {
            if ($db->transDepth > 0) $db->transRollback();
            throw $e;
        }
    }
}
