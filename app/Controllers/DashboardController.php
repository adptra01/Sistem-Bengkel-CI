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
        $weekStart = date('Y-m-d', strtotime('monday this week'));

        $salesToday = (float)($db->table('invoices')->selectSum('total','t')->where('invoice_date', $today)->where('status !=', 'unpaid')->get()->getRow()->t ?? 0);
        $unpaid = (float)($db->table('invoices')->selectSum('total','t')->whereIn('status', ['unpaid','partial'])->get()->getRow()->t ?? 0);
        $lowStockCount = (int)$db->table('parts')->where('stock_qty <= min_stock')->where('deleted_at IS NULL')->countAllResults();
        $activeWOCount = (int)$db->table('work_orders')->whereIn('status', ['draft','pending','in_progress'])->countAllResults();

        $lowStock = $db->table('parts')->where('stock_qty <= min_stock')->where('deleted_at IS NULL')->orderBy('stock_qty','ASC')->limit(6)->get()->getResult();
        $activeWOs = $db->table('work_orders wo')
            ->select("wo.*, COALESCE(NULLIF(wo.customer_name,''), c.name) as customer_display_name, COALESCE(NULLIF(wo.vehicle_plate,''), v.plate_number) as vehicle_display_plate")
            ->join('customers c','c.id=wo.customer_id','left')
            ->join('vehicles v','v.id=wo.vehicle_id','left')
            ->whereIn('wo.status', ['draft','pending','in_progress'])
            ->orderBy("CASE WHEN wo.status='in_progress' THEN 1 WHEN wo.status='pending' THEN 2 ELSE 3 END", 'ASC', false)
            ->orderBy('wo.id','DESC')
            ->limit(8)
            ->get()
            ->getResult();

        // Revenue split this week (from invoice_items)
        $serviceRev = (float)($db->table('invoice_items ii')
            ->selectSum('ii.subtotal','t')
            ->join('invoices i','i.id=ii.invoice_id','inner')
            ->where('ii.item_type','service')
            ->where('i.invoice_date >=',$weekStart)
            ->where('i.invoice_date <=',$today)
            ->get()->getRow()->t ?? 0);
        $partRev = (float)($db->table('invoice_items ii')
            ->selectSum('ii.subtotal','t')
            ->join('invoices i','i.id=ii.invoice_id','inner')
            ->where('ii.item_type','part')
            ->where('i.invoice_date >=',$weekStart)
            ->where('i.invoice_date <=',$today)
            ->get()->getRow()->t ?? 0);

        return view('dashboard/index', [
            'title' => 'Dashboard',
            'salesToday' => $salesToday,
            'unpaid' => $unpaid,
            'lowStockCount' => $lowStockCount,
            'activeWOCount' => $activeWOCount,
            'lowStock' => $lowStock,
            'activeWOs' => $activeWOs,
            'serviceRev' => $serviceRev,
            'partRev' => $partRev,
            'weekStart' => $weekStart,
            'today' => $today,
        ]);
    }
}
