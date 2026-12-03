<?php
namespace App\Services;

use Config\Database;
use RuntimeException;

class PaymentService
{
    protected ActivityLogService $activity;

    public function __construct(?ActivityLogService $activity = null)
    {
        $this->activity = $activity ?? new ActivityLogService();
    }

    public function create(int $invoiceId, float $amount, string $method, int $userId, ?string $requestToken = null, ?string $note = null): int
    {
        $db = Database::connect();
        $db->transBegin();
        try {
            if ($requestToken) {
                $existing = $db->table('payments')->where('request_token', $requestToken)->get()->getRow();
                if ($existing) { $db->transRollback(); return (int)$existing->id; }
            }
            $inv = $db->table('invoices')->where('id', $invoiceId)->get()->getRow();
            if (! $inv) throw new RuntimeException('Invoice tidak ditemukan.');
            $remaining = (float)$inv->total - (float)$inv->paid_amount;
            if ($amount <= 0) throw new RuntimeException('Jumlah pembayaran harus lebih dari 0.');
            if ($amount - $remaining > 0.01) throw new RuntimeException('Pembayaran melebihi sisa tagihan.');
            $now = date('Y-m-d H:i:s');
            $db->table('payments')->insert([
                'invoice_id'=>$invoiceId,'amount'=>$amount,'method'=>$method,'payment_date'=>$now,'note'=>$note,
                'request_token'=>$requestToken,'created_by'=>$userId,'created_at'=>$now
            ]);
            $paymentId = (int)$db->insertID();
            $paid = (float)$inv->paid_amount + $amount;
            $status = $paid + 0.01 >= (float)$inv->total ? 'paid' : 'partial';
            $db->table('invoices')->where('id',$invoiceId)->update(['paid_amount'=>$paid,'status'=>$status,'updated_at'=>$now]);
            $this->activity->log('payment.create','payment',$paymentId,'Pembayaran invoice '.$inv->invoice_number,null,['amount'=>$amount,'status'=>$status],$userId);
            $db->transCommit();
            return $paymentId;
        } catch (\Throwable $e) {
            if ($db->transDepth > 0) $db->transRollback();
            throw $e;
        }
    }
}
