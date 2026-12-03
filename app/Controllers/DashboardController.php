<?php
namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index()
    {
        if (! auth()->loggedIn()) {
            return redirect()->to('/login');
        }
        $db = \Config\Database::connect();
        $today = date('Y-m-d');
        $salesToday = (float)($db->table('invoices')->selectSum('total','t')->where('invoice_date', $today)->where('status !=', 'unpaid')->get()->getRow()->t ?? 0);
        $unpaid = (float)($db->table('invoices')->selectSum('total','t')->where('status', 'unpaid')->get()->getRow()->t ?? 0) + (float)($db->table('invoices')->selectSum('total','t')->where('status', 'partial')->get()->getRow()->t ?? 0);
        $lowStock = $db->table('parts')->where('stock_qty <= min_stock')->where('deleted_at IS NULL')->limit(10)->get()->getResult();
        $recentInvoices = $db->table('invoices')->orderBy('id','DESC')->limit(10)->get()->getResult();
        return view('dashboard/index', [
            'title' => 'Dashboard',
            'salesToday' => $salesToday,
            'unpaid' => $unpaid,
            'lowStock' => $lowStock,
            'recentInvoices' => $recentInvoices,
        ]);
    }
}
