<?php
namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use RuntimeException;

class InventoryService
{
    protected ActivityLogService $activityLog;

    public function __construct(?ActivityLogService $activityLog = null)
    {
        $this->activityLog = $activityLog ?? new ActivityLogService();
    }

    /**
     * Stock in: increases part stock and writes IN ledger.
     * @throws RuntimeException
     */
    public function stockIn(int $partId, int $qty, array $meta = [], ?BaseConnection $db = null): int
    {
        if ($qty <= 0) {
            throw new RuntimeException('Qty stok masuk harus lebih dari 0.');
        }
        return $this->mutate($partId, $qty, 'IN', $meta, $db);
    }

    /**
     * Stock out: decreases part stock and writes OUT ledger. qty is positive input.
     * @throws RuntimeException
     */
    public function stockOut(int $partId, int $qty, array $meta = [], ?BaseConnection $db = null): int
    {
        if ($qty <= 0) {
            throw new RuntimeException('Qty stok keluar harus lebih dari 0.');
        }
        return $this->mutate($partId, -$qty, 'OUT', $meta, $db);
    }

    /**
     * Adjustment: qtySigned can be positive or negative. Reason required.
     * @throws RuntimeException
     */
    public function adjustStock(int $partId, int $qtySigned, array $meta = [], ?BaseConnection $db = null): int
    {
        if ($qtySigned === 0) {
            throw new RuntimeException('Qty penyesuaian tidak boleh 0.');
        }
        $note = trim((string) ($meta['note'] ?? ''));
        if ($note === '') {
            throw new RuntimeException('Alasan penyesuaian stok wajib diisi.');
        }
        return $this->mutate($partId, $qtySigned, 'ADJ', $meta, $db);
    }

    /**
     * Core mutation. Must keep parts.stock_qty and inventory_transactions consistent.
     * @return int inventory_transactions.id
     */
    protected function mutate(int $partId, int $qtySigned, string $type, array $meta, ?BaseConnection $db = null): int
    {
        $db = $db ?? Database::connect();
        $ownTx = $db->transDepth === 0;
        if ($ownTx) {
            $db->transBegin();
        }

        try {
            // lock/read part
            $partRow = $db->table('parts')->where('id', $partId)->get()->getRow();
            if (! $partRow) {
                throw new RuntimeException('Sparepart tidak ditemukan.');
            }
            $current = (int) $partRow->stock_qty;
            $newStock = $current + $qtySigned;
            if ($newStock < 0) {
                throw new RuntimeException('Stok tidak mencukupi untuk ' . ($partRow->name ?? 'part') . '. Stok saat ini: ' . $current . '.');
            }

            // atomic update guard
            if ($qtySigned < 0) {
                $db->query('UPDATE parts SET stock_qty = stock_qty + ?, updated_at = ? WHERE id = ? AND stock_qty >= ?', [$qtySigned, date('Y-m-d H:i:s'), $partId, abs($qtySigned)]);
            } else {
                $db->query('UPDATE parts SET stock_qty = stock_qty + ?, updated_at = ? WHERE id = ?', [$qtySigned, date('Y-m-d H:i:s'), $partId]);
            }
            if ($db->affectedRows() < 1) {
                throw new RuntimeException('Gagal memperbarui stok. Stok mungkin berubah, coba lagi.');
            }

            $now = date('Y-m-d H:i:s');
            $txData = [
                'part_id' => $partId,
                'type' => $type,
                'qty' => $qtySigned,
                'stock_after' => $newStock,
                'supplier_id' => $meta['supplier_id'] ?? null,
                'reference_type' => $meta['reference_type'] ?? null,
                'reference_id' => $meta['reference_id'] ?? null,
                'note' => $meta['note'] ?? null,
                'transaction_date' => $meta['transaction_date'] ?? $now,
                'created_by' => $meta['created_by'] ?? (function_exists('auth') && auth()->id() ? auth()->id() : null),
                'created_at' => $now,
            ];
            $db->table('inventory_transactions')->insert($txData);
            $txId = (int) $db->insertID();

            $action = $type === 'IN' ? 'stock.in' : ($type === 'OUT' ? 'stock.out' : 'stock.adjust');
            $this->activityLog->log($action, 'part', $partId, $meta['note'] ?? null, ['stock_qty' => $current], ['stock_qty' => $newStock, 'tx_id' => $txId], $txData['created_by']);

            if ($ownTx) {
                $db->transCommit();
            }
            return $txId;
        } catch (\Throwable $e) {
            if ($ownTx && $db->transDepth > 0) {
                $db->transRollback();
            }
            throw $e;
        }
    }

    /**
     * Stock out for a WO part row; updates qty_issued.
     */
    public function stockOutForWorkOrderPart(int $workOrderPartId, int $qty, ?int $userId = null, ?BaseConnection $db = null): int
    {
        $db = $db ?? Database::connect();
        $ownTx = $db->transDepth === 0;
        if ($ownTx) $db->transBegin();
        try {
            $row = $db->table('work_order_parts')->where('id', $workOrderPartId)->get()->getRow();
            if (! $row) throw new RuntimeException('Baris part WO tidak ditemukan.');
            if ($qty <= 0) throw new RuntimeException('Qty keluar harus lebih dari 0.');
            $remainingToIssue = (int)$row->qty - (int)$row->qty_issued;
            if ($qty > $remainingToIssue) throw new RuntimeException('Qty melebihi sisa yang belum dikeluarkan.');
            $txId = $this->stockOut((int)$row->part_id, $qty, [
                'reference_type' => 'work_order',
                'reference_id' => (int)$row->work_order_id,
                'note' => 'Stock-out WO #' . $row->work_order_id . ' part ' . $row->part_name,
                'created_by' => $userId,
            ], $db);
            $db->table('work_order_parts')->where('id', $workOrderPartId)->update([
                'qty_issued' => (int)$row->qty_issued + $qty,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if ($ownTx) $db->transCommit();
            return $txId;
        } catch (\Throwable $e) {
            if ($ownTx && $db->transDepth > 0) $db->transRollback();
            throw $e;
        }
    }
}
