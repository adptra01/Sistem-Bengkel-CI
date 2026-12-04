<?php

namespace App\Controllers;

use App\Models\PartModel;
use App\Models\SupplierModel;
use App\Services\InventoryService;
use RuntimeException;

class InventoryController extends BaseController
{
    protected InventoryService $inventory;

    public function __construct()
    {
        $this->inventory = new InventoryService();
    }

    public function index()
    {
        $partModel = new PartModel();
        $q = trim((string) $this->request->getGet('q'));

        $filter = (string) $this->request->getGet('filter');
        $db = \Config\Database::connect();
        $totalCount = (int) $db->table('parts')->where('deleted_at IS NULL', null, false)->countAllResults();
        $lowCount = (int) $db->table('parts')->where('deleted_at IS NULL', null, false)->where('stock_qty <= min_stock', null, false)->where('stock_qty >', 0)->countAllResults();
        $outCount = (int) $db->table('parts')->where('deleted_at IS NULL', null, false)->where('stock_qty <=', 0)->countAllResults();

        $partModel->select('id, name, sku, stock_qty, min_stock, sell_price');
        if ($q !== '') {
            $partModel->groupStart()
                ->like('name', $q)
                ->orLike('sku', $q)
                ->groupEnd();
        }
        if ($filter === 'low') {
            $partModel->where('stock_qty <= min_stock', null, false)->where('stock_qty >', 0);
        } elseif ($filter === 'out') {
            $partModel->where('stock_qty <=', 0);
        }
        $partModel->orderBy('name', 'ASC');

        $parts = $partModel->paginate(20);
        $pager = $partModel->pager;

        return view('inventory/index', [
            'title'      => 'Inventori',
            'parts'      => $parts,
            'pager'      => $pager,
            'q'          => $q,
            'filter'     => $filter,
            'totalCount' => $totalCount,
            'lowCount'   => $lowCount,
            'outCount'   => $outCount,
        ]);
    }

    public function stockInForm()
    {
        $partModel = new PartModel();
        $supplierModel = new SupplierModel();

        return view('inventory/stock_in', [
            'title'     => 'Stok Masuk',
            'parts'     => $partModel->orderBy('name', 'ASC')->findAll(),
            'suppliers' => $supplierModel->orderBy('name', 'ASC')->findAll(),
            'selectedPartId' => (int) ($this->request->getGet('part_id') ?? 0),
        ]);
    }

    public function stockIn()
    {
        $rules = [
            'part_id'          => 'required|is_natural_no_zero',
            'supplier_id'      => 'required|is_natural_no_zero',
            'qty'              => 'required|is_natural_no_zero',
            'transaction_date' => 'required|valid_date[Y-m-d]',
            'note'             => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $partId = (int) $this->request->getPost('part_id');
        $supplierId = (int) $this->request->getPost('supplier_id');
        $qty = (int) $this->request->getPost('qty');
        $note = trim((string) $this->request->getPost('note'));
        $transactionDate = (string) $this->request->getPost('transaction_date');

        // verify supplier exists
        $supplierModel = new SupplierModel();
        if (! $supplierModel->find($supplierId)) {
            return redirect()->back()->withInput()->with('error', 'Supplier tidak ditemukan.');
        }

        try {
            $this->inventory->stockIn($partId, $qty, [
                'supplier_id'      => $supplierId,
                'note'             => $note !== '' ? $note : null,
                'transaction_date' => $transactionDate . ' ' . date('H:i:s'),
                'created_by'       => auth()->id(),
            ]);
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to('/inventory')->with('message', 'Stok masuk berhasil dicatat.');
    }

    public function adjustForm()
    {
        if (! $this->isOwner()) {
            return redirect()->to('/inventory')->with('error', 'Akses ditolak.');
        }

        $partModel = new PartModel();
        return view('inventory/adjust', [
            'title' => 'Penyesuaian Stok',
            'parts' => $partModel->orderBy('name', 'ASC')->findAll(),
            'selectedPartId' => (int) ($this->request->getGet('part_id') ?? 0),
        ]);
    }

    public function adjust()
    {
        if (! $this->isOwner()) {
            return redirect()->to('/inventory')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'part_id'    => 'required|is_natural_no_zero',
            'qty_signed' => 'required|integer',
            'note'       => 'required|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $partId = (int) $this->request->getPost('part_id');
        $qtySigned = (int) $this->request->getPost('qty_signed');
        $note = trim((string) $this->request->getPost('note'));

        if ($qtySigned === 0) {
            return redirect()->back()->withInput()->with('error', 'Qty penyesuaian tidak boleh 0.');
        }
        if ($note === '') {
            return redirect()->back()->withInput()->with('error', 'Alasan penyesuaian stok wajib diisi.');
        }

        try {
            $this->inventory->adjustStock($partId, $qtySigned, [
                'note'       => $note,
                'created_by' => auth()->id(),
            ]);
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to('/inventory/history')->with('message', 'Penyesuaian stok berhasil dicatat.');
    }

    public function history()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('inventory_transactions it')
            ->select('it.*, p.name as part_name, p.sku as part_sku, u.username as user_name')
            ->join('parts p', 'p.id = it.part_id', 'left')
            ->join('users u', 'u.id = it.created_by', 'left');

        $partId = $this->request->getGet('part_id');
        $type = trim((string) $this->request->getGet('type'));
        $dateFrom = trim((string) $this->request->getGet('date_from'));
        $dateTo = trim((string) $this->request->getGet('date_to'));

        if ($partId !== null && $partId !== '' && ctype_digit((string) $partId)) {
            $builder->where('it.part_id', (int) $partId);
        }
        if (in_array($type, ['IN', 'OUT', 'ADJ'], true)) {
            $builder->where('it.type', $type);
        }
        if ($dateFrom !== '') {
            $builder->where('it.transaction_date >=', $dateFrom . ' 00:00:00');
        }
        if ($dateTo !== '') {
            $builder->where('it.transaction_date <=', $dateTo . ' 23:59:59');
        }

        $builder->orderBy('it.transaction_date', 'DESC')->orderBy('it.id', 'DESC');

        $perPage = 20;
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $total = $builder->countAllResults(false);
        $transactions = $builder->get($perPage, ($page - 1) * $perPage)->getResult();
        $pager = service('pager');
        $pager->store('default', $page, $perPage, $total);

        $partModel = new PartModel();
        $parts = $partModel->orderBy('name', 'ASC')->findAll();

        return view('inventory/history', [
            'title'        => 'Riwayat Stok',
            'transactions' => $transactions,
            'pager'        => $pager,
            'parts'        => $parts,
            'filters'      => [
                'part_id'   => $partId,
                'type'      => $type,
                'date_from' => $dateFrom,
                'date_to'   => $dateTo,
            ],
        ]);
    }

    public function export()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('parts')->select('id,name,sku,stock_qty,min_stock,sell_price')->where('deleted_at IS NULL')->orderBy('name','ASC')->get()->getResultArray();
        $filename = 'inventory-stock-' . date('Ymd-His') . '.csv';
        return $this->csvResponse($filename, ['id','name','sku','stock_qty','min_stock','sell_price'], $rows);
    }

    private function csvResponse(string $filename, array $headers, array $rows)
    {
        $fh = fopen('php://temp', 'r+');
        fputcsv($fh, $headers);
        foreach ($rows as $r) {
            $line = [];
            foreach ($headers as $h) { $line[] = $r[$h] ?? ''; }
            fputcsv($fh, $line);
        }
        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);
        return $this->response->setHeader('Content-Type','text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition','attachment; filename="'.$filename.'"')
            ->setBody($csv);
    }

    private function isOwner(): bool
    {
        return function_exists('auth') && auth()->user() && auth()->user()->inGroup('owner');
    }
}
