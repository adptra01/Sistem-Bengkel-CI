<?php

namespace App\Controllers;

class ReportController extends BaseController
{
    public function index()
    {
        if (! auth()->user()?->inGroup('owner')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $start = $this->request->getGet('start_date') ?: date('Y-m-01');
        $end   = $this->request->getGet('end_date') ?: date('Y-m-d');

        if (! $this->isValidDate($start)) {
            $start = date('Y-m-01');
        }
        if (! $this->isValidDate($end)) {
            $end = date('Y-m-d');
        }

        $db = \Config\Database::connect();

        $invoiceQuery = $db->table('invoices')
            ->where('invoice_date >=', $start)
            ->where('invoice_date <=', $end);

        $totals = $db->table('invoices')
            ->selectSum('total', 'total_sales')
            ->selectSum('paid_amount', 'total_paid')
            ->selectCount('id', 'invoice_count')
            ->where('invoice_date >=', $start)
            ->where('invoice_date <=', $end)
            ->get()
            ->getRow();

        $totalSales = (float) ($totals->total_sales ?? 0);
        $totalPaid  = (float) ($totals->total_paid ?? 0);
        $unpaid     = max(0.0, $totalSales - $totalPaid);
        $invoiceCount = (int) ($totals->invoice_count ?? 0);

        $recentInvoices = $db->table('invoices i')
            ->select("i.id, i.invoice_number, i.invoice_date, i.total, i.paid_amount, i.status, COALESCE(NULLIF(i.customer_name,''), c.name) AS customer_name")
            ->join('customers c', 'c.id = i.customer_id', 'left')
            ->where('i.invoice_date >=', $start)
            ->where('i.invoice_date <=', $end)
            ->orderBy('i.invoice_date', 'DESC')
            ->orderBy('i.id', 'DESC')
            ->limit(20)
            ->get()
            ->getResult();

        $lowStockParts = $db->table('parts')
            ->select('id, name, sku, stock_qty, min_stock')
            ->where('deleted_at IS NULL', null, false)
            ->where('stock_qty <= min_stock', null, false)
            ->orderBy('stock_qty', 'ASC')
            ->limit(10)
            ->get()
            ->getResult();

        $topParts = $db->table('invoice_items ii')
            ->select('ii.name, SUM(ii.qty) AS qty_sold, SUM(ii.subtotal) AS revenue')
            ->join('invoices i', 'i.id = ii.invoice_id', 'inner')
            ->where('ii.item_type', 'part')
            ->where('i.invoice_date >=', $start)
            ->where('i.invoice_date <=', $end)
            ->groupBy('ii.item_id')
            ->groupBy('ii.name')
            ->orderBy('qty_sold', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();

        return view('reports/index', [
            'title'          => 'Laporan',
            'startDate'      => $start,
            'endDate'        => $end,
            'totalSales'     => $totalSales,
            'totalPaid'      => $totalPaid,
            'unpaid'         => $unpaid,
            'invoiceCount'   => $invoiceCount,
            'recentInvoices' => $recentInvoices,
            'lowStockParts'  => $lowStockParts,
            'topParts'       => $topParts,
        ]);
    }

    public function export()
    {
        if (! auth()->user()?->inGroup('owner')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }
        $start = (string) ($this->request->getGet('start_date') ?? date('Y-m-01'));
        $end   = (string) ($this->request->getGet('end_date') ?? date('Y-m-d'));
        if (! $this->isValidDate($start)) $start = date('Y-m-01');
        if (! $this->isValidDate($end)) $end = date('Y-m-d');
        $db = \Config\Database::connect();
        $rows = $db->table('invoices i')
            ->select("i.invoice_number,i.invoice_date,i.total,i.paid_amount,i.status,COALESCE(NULLIF(i.customer_name,''), c.name) as customer_name")
            ->join('customers c','c.id=i.customer_id','left')
            ->where('i.invoice_date >=',$start)->where('i.invoice_date <=',$end)
            ->orderBy('i.invoice_date','ASC')->get()->getResultArray();
        $filename = 'report-sales-'.$start.'-to-'.$end.'.csv';
        $fh = fopen('php://temp','r+');
        fputcsv($fh,['invoice_number','invoice_date','customer','total','paid_amount','status']);
        foreach ($rows as $r) fputcsv($fh,[$r['invoice_number'],$r['invoice_date'],$r['customer_name'],$r['total'],$r['paid_amount'],$r['status']]);
        rewind($fh); $csv = stream_get_contents($fh); fclose($fh);
        return $this->response->setHeader('Content-Type','text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition','attachment; filename="'.$filename.'"')
            ->setBody($csv);
    }

    private function isValidDate(string $date): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }
}
