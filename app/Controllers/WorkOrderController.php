<?php
namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\VehicleModel;
use App\Models\PartModel;
use App\Models\ServiceModel;
use App\Models\WorkOrderModel;
use App\Services\WorkOrderService;

class WorkOrderController extends BaseController
{
    protected WorkOrderService $service;

    public function __construct()
    {
        $this->service = new WorkOrderService();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $q = trim((string)$this->request->getGet('q'));
        $b = $db->table('work_orders wo')
            ->select("wo.*, COALESCE(NULLIF(wo.customer_name,''), c.name) as customer_display_name, COALESCE(NULLIF(wo.vehicle_plate,''), v.plate_number) as vehicle_display_plate")
            ->join('customers c','c.id=wo.customer_id','left')
            ->join('vehicles v','v.id=wo.vehicle_id','left')
            ->orderBy('wo.id','DESC');
        if ($q !== '') {
            $b->groupStart()
                ->like('wo.wo_number', $q)
                ->orLike('c.name', $q)
                ->orLike('v.plate_number', $q)
                ->orLike('wo.customer_name', $q)
                ->orLike('wo.vehicle_plate', $q)
                ->groupEnd();
        }
        $data['title']='Work Orders';
        $data['rows']=$b->limit(50)->get()->getResult();
        $data['q']=$q;
        return view('work_orders/index', $data);
    }

    public function new()
    {
        return view('work_orders/form', $this->formData([
            'title' => 'Buat Work Order',
            'quick' => $this->request->getGet('quick') === '1',
        ]));
    }

    public function create()
    {
        $data = $this->collect();
        $rules = $this->rules();
        if (! $this->validate($rules)) return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());

        try {
            $id = $this->service->create($data, (int)auth()->id());
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        if ($this->request->getPost('action') === 'complete') {
            return $this->finish($id);
        }

        return redirect()->to('/work-orders/'.$id)->with('message','Work order dibuat.');
    }

    public function show($id = null)
    {
        $db = \Config\Database::connect();
        $wo = $db->table('work_orders wo')
            ->select("wo.*, COALESCE(NULLIF(wo.customer_name,''), c.name) as customer_display_name, COALESCE(NULLIF(wo.vehicle_plate,''), v.plate_number) as vehicle_display_plate, v.brand, v.model")
            ->join('customers c','c.id=wo.customer_id','left')
            ->join('vehicles v','v.id=wo.vehicle_id','left')
            ->where('wo.id',(int)$id)->get()->getRow();
        if (! $wo) return redirect()->to('/work-orders')->with('error','WO tidak ditemukan.');
        $svc = $db->table('work_order_services')->where('work_order_id',(int)$id)->get()->getResult();
        $parts = $db->table('work_order_parts wop')->select('wop.*, p.stock_qty as current_stock')->join('parts p','p.id=wop.part_id','left')->where('work_order_id',(int)$id)->get()->getResult();
        $invoice = $db->table('invoices')->where('work_order_id',(int)$id)->get()->getRow();
        return view('work_orders/show', ['title'=>'WO '.$wo->wo_number,'wo'=>$wo,'services'=>$svc,'parts'=>$parts,'invoice'=>$invoice]);
    }

    public function edit($id = null)
    {
        $db = \Config\Database::connect();
        $wo = $db->table('work_orders wo')
            ->select('wo.*, c.name as master_customer_name, v.plate_number as master_vehicle_plate')
            ->join('customers c', 'c.id = wo.customer_id', 'left')
            ->join('vehicles v', 'v.id = wo.vehicle_id', 'left')
            ->where('wo.id', (int)$id)
            ->get()->getRow();
        if (! $wo) return redirect()->to('/work-orders')->with('error','WO tidak ditemukan.');
        if (in_array($wo->status,['completed','invoiced','cancelled'],true)) return redirect()->back()->with('error','WO tidak dapat diedit.');
        $svc = $db->table('work_order_services')->where('work_order_id',(int)$id)->get()->getResultArray();
        $parts = $db->table('work_order_parts')->where('work_order_id',(int)$id)->get()->getResultArray();
        return view('work_orders/form', $this->formData(['title'=>'Edit WO','wo'=>$wo,'svcRows'=>$svc,'partRows'=>$parts]));
    }

    public function update($id = null)
    {
        $data = $this->collect();
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->service->update((int)$id, $data, (int)auth()->id());
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        if ($this->request->getPost('action') === 'complete') {
            return $this->finish((int)$id);
        }

        return redirect()->to('/work-orders/'.$id)->with('message','WO diperbarui.');
    }

    /**
     * Selesaikan WO lalu buat invoice dalam satu aksi (alur cepat).
     */
    public function complete($id = null)
    {
        return $this->finish((int)$id);
    }

    protected function finish(int $id)
    {
        $token = (string)$this->request->getPost('request_token');
        if ($token === '') {
            $token = bin2hex(random_bytes(16));
        }

        try {
            $invoiceId = $this->service->completeAndInvoice($id, (int)auth()->id(), $token);
            return redirect()->to('/invoices/'.$invoiceId)->with('message','WO selesai dan invoice dibuat.');
        } catch (\Throwable $e) {
            return redirect()->to('/work-orders/'.$id)->with('error','WO tersimpan, tetapi invoice gagal: '.$e->getMessage());
        }
    }

    protected function rules(): array
    {
        return [
            'customer_id'   => 'permit_empty|is_natural_no_zero',
            'vehicle_id'    => 'permit_empty|is_natural_no_zero',
            'customer_name' => 'permit_empty|max_length[150]',
            'vehicle_plate' => 'permit_empty|max_length[30]',
            'work_date'     => 'required|valid_date',
        ];
    }

    public function status($id = null)
    {
        $status = (string)$this->request->getPost('status');
        try {
            $this->service->updateStatus((int)$id, $status, (int)auth()->id());
            return redirect()->back()->with('message','Status diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function issuePart($partRowId = null)
    {
        $qty = (int)$this->request->getPost('qty');
        try {
            $this->service->issuePart((int)$partRowId, $qty, (int)auth()->id());
            return redirect()->back()->with('message','Stok part dikeluarkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    protected function formData(array $extra=[]): array
    {
        $db = \Config\Database::connect();
        return array_merge([
            'customers'=>$db->table('customers')->where('deleted_at IS NULL')->orderBy('name')->get()->getResult(),
            'vehicles'=>$db->table('vehicles')->where('deleted_at IS NULL')->orderBy('plate_number')->get()->getResult(),
            'parts'=>$db->table('parts')->where('deleted_at IS NULL')->orderBy('name')->get()->getResult(),
            'services'=>$db->table('services')->where('deleted_at IS NULL')->orderBy('name')->get()->getResult(),
            'wo'=>null,'svcRows'=>[],'partRows'=>[]
        ], $extra);
    }

    protected function collect(): array
    {
        return [
            'customer_id'=>$this->request->getPost('customer_id'),
            'vehicle_id'=>$this->request->getPost('vehicle_id'),
            'customer_name'=>$this->request->getPost('customer_name'),
            'vehicle_plate'=>$this->request->getPost('vehicle_plate'),
            'work_date'=>$this->request->getPost('work_date'),
            'notes'=>$this->request->getPost('notes'),
            'services'=>$this->request->getPost('services') ?? [],
            'parts'=>$this->request->getPost('parts') ?? [],
        ];
    }
}
