<?php
namespace App\Services;

use Config\Database;
use RuntimeException;

class WorkOrderService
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

    public function create(array $data, int $userId): int
    {
        $db = Database::connect();
        $db->transBegin();
        try {
            $woNumber = $this->docs->nextNumber('WO', $db, $data['work_date'] ?? date('Y-m-d'));
            $db->table('work_orders')->insert([
                'wo_number' => $woNumber,
                'customer_id' => (int)$data['customer_id'],
                'vehicle_id' => (int)$data['vehicle_id'],
                'status' => 'draft',
                'notes' => $data['notes'] ?? null,
                'work_date' => $data['work_date'] ?? date('Y-m-d'),
                'created_by' => $userId,
                'updated_by' => $userId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $woId = (int)$db->insertID();
            $this->syncServices($db, $woId, $data['services'] ?? []);
            $this->syncParts($db, $woId, $data['parts'] ?? []);
            $this->activity->log('wo.create', 'work_order', $woId, 'WO dibuat ' . $woNumber, null, ['status' => 'draft'], $userId);
            $db->transCommit();
            return $woId;
        } catch (\Throwable $e) {
            if ($db->transDepth > 0) $db->transRollback();
            throw $e;
        }
    }

    public function update(int $woId, array $data, int $userId): void
    {
        $db = Database::connect();
        $db->transBegin();
        try {
            $wo = $this->getWorkOrderOrFail($db, $woId);
            if (in_array($wo->status, ['completed', 'invoiced', 'cancelled'], true)) {
                throw new RuntimeException('WO dengan status ' . $wo->status . ' tidak dapat diubah.');
            }
            $db->table('work_orders')->where('id', $woId)->update([
                'customer_id' => (int)$data['customer_id'],
                'vehicle_id' => (int)$data['vehicle_id'],
                'notes' => $data['notes'] ?? null,
                'work_date' => $data['work_date'] ?? $wo->work_date,
                'updated_by' => $userId,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $this->syncServices($db, $woId, $data['services'] ?? [], true);
            $this->syncParts($db, $woId, $data['parts'] ?? [], true);
            $this->activity->log('wo.update', 'work_order', $woId, 'WO diperbarui', null, $data, $userId);
            $db->transCommit();
        } catch (\Throwable $e) {
            if ($db->transDepth > 0) $db->transRollback();
            throw $e;
        }
    }

    public function updateStatus(int $woId, string $status, int $userId): void
    {
        $db = Database::connect();
        $db->transBegin();
        try {
            $wo = $this->getWorkOrderOrFail($db, $woId);
            $allowed = [
                'draft' => ['pending', 'cancelled'],
                'pending' => ['completed', 'cancelled'],
                'completed' => [], // invoiced by InvoiceService
                'invoiced' => [],
                'cancelled' => [],
            ];
            if (! in_array($status, $allowed[$wo->status] ?? [], true)) {
                throw new RuntimeException('Transisi status tidak diizinkan.');
            }
            if ($status === 'cancelled') {
                $issued = $db->table('work_order_parts')->selectSum('qty_issued')->where('work_order_id', $woId)->get()->getRow();
                if (((int)($issued->qty_issued ?? 0)) > 0) {
                    throw new RuntimeException('WO tidak dapat dibatalkan karena sudah ada stok yang dikeluarkan.');
                }
            }
            $update = ['status' => $status, 'updated_by' => $userId, 'updated_at' => date('Y-m-d H:i:s')];
            if ($status === 'completed') $update['completed_at'] = date('Y-m-d H:i:s');
            if ($status === 'cancelled') $update['cancelled_at'] = date('Y-m-d H:i:s');
            $db->table('work_orders')->where('id', $woId)->update($update);
            $this->activity->log('wo.status', 'work_order', $woId, "Status WO $wo->wo_number: $wo->status -> $status", ['status'=>$wo->status], ['status'=>$status], $userId);
            $db->transCommit();
        } catch (\Throwable $e) {
            if ($db->transDepth > 0) $db->transRollback();
            throw $e;
        }
    }

    public function issuePart(int $workOrderPartId, int $qty, int $userId): void
    {
        $db = Database::connect();
        $db->transBegin();
        try {
            $row = $db->table('work_order_parts')->where('id', $workOrderPartId)->get()->getRow();
            if (! $row) throw new RuntimeException('Baris part WO tidak ditemukan.');
            $wo = $this->getWorkOrderOrFail($db, (int)$row->work_order_id);
            if (! in_array($wo->status, ['draft','pending'], true)) {
                throw new RuntimeException('Stock-out hanya untuk WO draft/pending.');
            }
            $this->inventory->stockOutForWorkOrderPart($workOrderPartId, $qty, $userId, $db);
            $db->transCommit();
        } catch (\Throwable $e) {
            if ($db->transDepth > 0) $db->transRollback();
            throw $e;
        }
    }

    protected function syncServices($db, int $woId, array $services, bool $replace = false): void
    {
        if ($replace) $db->table('work_order_services')->where('work_order_id', $woId)->delete();
        foreach ($services as $s) {
            $serviceId = (int)($s['service_id'] ?? 0);
            $qty = (float)($s['qty'] ?? 1);
            $price = (float)($s['price'] ?? 0);
            $name = trim((string)($s['service_name'] ?? ''));
            if ($serviceId > 0 && $name === '') {
                $svc = $db->table('services')->where('id', $serviceId)->get()->getRow();
                $name = $svc->name ?? 'Service';
                if ($price <= 0 && $svc) $price = (float)$svc->price;
            }
            if ($name === '' || $qty <= 0) continue;
            $db->table('work_order_services')->insert([
                'work_order_id' => $woId,
                'service_id' => $serviceId ?: null,
                'service_name' => $name,
                'qty' => $qty,
                'price' => $price,
                'subtotal' => $qty * $price,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    protected function syncParts($db, int $woId, array $parts, bool $replace = false): void
    {
        if ($replace) {
            $issued = $db->table('work_order_parts')->selectSum('qty_issued')->where('work_order_id', $woId)->get()->getRow();
            if (((int)($issued->qty_issued ?? 0)) > 0) {
                throw new RuntimeException('Tidak dapat mengubah baris part setelah ada stock-out. Gunakan alur yang sesuai.');
            }
            $db->table('work_order_parts')->where('work_order_id', $woId)->delete();
        }
        foreach ($parts as $p) {
            $partId = (int)($p['part_id'] ?? 0);
            $qty = (int)($p['qty'] ?? 1);
            $price = (float)($p['price'] ?? 0);
            $name = trim((string)($p['part_name'] ?? ''));
            if ($partId > 0 && $name === '') {
                $part = $db->table('parts')->where('id', $partId)->get()->getRow();
                $name = $part->name ?? 'Part';
                if ($price <= 0 && $part) $price = (float)$part->sell_price;
            }
            if ($name === '' || $qty <= 0) continue;
            $db->table('work_order_parts')->insert([
                'work_order_id' => $woId,
                'part_id' => $partId ?: null,
                'part_name' => $name,
                'qty' => $qty,
                'qty_issued' => 0,
                'price' => $price,
                'subtotal' => $qty * $price,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    protected function getWorkOrderOrFail($db, int $woId): object
    {
        $wo = $db->table('work_orders')->where('id', $woId)->get()->getRow();
        if (! $wo) throw new RuntimeException('Work order tidak ditemukan.');
        return $wo;
    }
}
