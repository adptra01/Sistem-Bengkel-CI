<?php

namespace App\Controllers;

class PaymentController extends BaseController
{
    public function index()
    {
        $user = auth()->user();
        if (! $user || (! $user->inGroup('owner') && ! $user->inGroup('cashier'))) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();
        $payments = $db->table('payments p')
            ->select('p.id, p.amount, p.method, p.payment_date, p.created_at, p.note, i.invoice_number, i.id AS invoice_id')
            ->join('invoices i', 'i.id = p.invoice_id', 'left')
            ->orderBy('p.payment_date', 'DESC')
            ->orderBy('p.id', 'DESC')
            ->limit(100)
            ->get()
            ->getResult();

        return view('payments/index', [
            'title'    => 'Pembayaran',
            'payments' => $payments,
        ]);
    }
}
