<?php
namespace App\Controllers;

use App\Services\InvoiceService;
use App\Services\PaymentService;

class InvoiceController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('invoices i')->select("i.*, COALESCE(NULLIF(i.customer_name,''), c.name) as customer_display_name")->join('customers c','c.id=i.customer_id','left')->orderBy('i.id','DESC')->limit(100)->get()->getResult();
        return view('invoices/index', ['title'=>'Invoice','rows'=>$rows]);
    }

    public function new()
    {
        $db = \Config\Database::connect();
        $wos = $db->table('work_orders wo')->select("wo.id, wo.wo_number, COALESCE(NULLIF(wo.customer_name,''), c.name) as customer_display_name")->join('customers c','c.id=wo.customer_id','left')->where('wo.status','completed')->orderBy('wo.id','DESC')->get()->getResult();
        return view('invoices/new', ['title'=>'Buat Invoice','workOrders'=>$wos]);
    }

    public function create()
    {
        $woId = (int)$this->request->getPost('work_order_id');
        $token = (string)$this->request->getPost('request_token');
        if ($woId <= 0) return redirect()->back()->with('error','Pilih Work Order.');
        if ($token === '') $token = bin2hex(random_bytes(16));
        try {
            $svc = new InvoiceService();
            $id = $svc->createFromWorkOrder($woId, (int)auth()->id(), $token);
            return redirect()->to('/invoices/'.$id)->with('message','Invoice dibuat.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($id = null)
    {
        $db = \Config\Database::connect();
        $inv = $db->table('invoices i')->select("i.*, COALESCE(NULLIF(i.customer_name,''), c.name) as customer_display_name, COALESCE(NULLIF(i.vehicle_plate,''), v.plate_number) as vehicle_display_plate")->join('customers c','c.id=i.customer_id','left')->join('vehicles v','v.id=i.vehicle_id','left')->where('i.id',(int)$id)->get()->getRow();
        if (! $inv) return redirect()->to('/invoices')->with('error','Invoice tidak ditemukan.');
        $items = $db->table('invoice_items')->where('invoice_id',(int)$id)->get()->getResult();
        $payments = $db->table('payments')->where('invoice_id',(int)$id)->orderBy('id','ASC')->get()->getResult();
        return view('invoices/show', ['title'=>'Invoice '.$inv->invoice_number,'inv'=>$inv,'items'=>$items,'payments'=>$payments]);
    }

    public function print($id = null)
    {
        $db = \Config\Database::connect();
        $inv = $db->table('invoices i')->select("i.*, COALESCE(NULLIF(i.customer_name,''), c.name) as customer_display_name, COALESCE(NULLIF(i.vehicle_plate,''), v.plate_number) as vehicle_display_plate")->join('customers c','c.id=i.customer_id','left')->join('vehicles v','v.id=i.vehicle_id','left')->where('i.id',(int)$id)->get()->getRow();
        if (! $inv) return redirect()->to('/invoices')->with('error','Invoice tidak ditemukan.');
        $items = $db->table('invoice_items')->where('invoice_id',(int)$id)->get()->getResult();
        $payments = $db->table('payments')->where('invoice_id',(int)$id)->orderBy('id','ASC')->get()->getResult();
        $html = view('pdf/invoice', ['inv'=>$inv,'items'=>$items,'payments'=>$payments]);
        try {
            $dompdf = new \Dompdf\Dompdf(['isRemoteEnabled' => false, 'isHtml5ParserEnabled' => true]);
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream(($inv->invoice_number ?: 'invoice').'.pdf', ['Attachment' => false]);
            return;
        } catch (\Throwable $e) {
            return $this->response->setHeader('Content-Type','text/html; charset=UTF-8')->setBody($html);
        }
    }

    public function pay($id = null)
    {
        $amount = (float)$this->request->getPost('amount');
        $method = (string)$this->request->getPost('method');
        $token = (string)$this->request->getPost('request_token');
        $note = trim((string)$this->request->getPost('note'));
        if ($token === '') $token = bin2hex(random_bytes(16));
        try {
            $svc = new PaymentService();
            $svc->create((int)$id, $amount, $method ?: 'cash', (int)auth()->id(), $token, $note !== '' ? $note : null);
            return redirect()->back()->with('message','Pembayaran tersimpan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
