<?php

namespace App\Controllers;

use App\Models\PartModel;

class PartController extends BaseController
{
    protected PartModel $parts;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->parts = new PartModel();
    }

    private function isOwner(): bool
    {
        $user = auth()->user();
        return $user !== null && $user->inGroup('owner');
    }

    private function ownerOnlyRedirect()
    {
        return redirect()->to('/parts')->with('error', 'Akses ditolak. Hanya Owner yang dapat mengelola sparepart.');
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $builder = $this->parts;
        if ($q !== '') {
            $builder = $builder->like('name', $q);
        }
        $data = [
            'title'   => 'Sparepart',
            'parts'   => $builder->orderBy('name', 'ASC')->paginate(10),
            'pager'   => $this->parts->pager,
            'q'       => $q,
            'isOwner' => $this->isOwner(),
        ];
        return view('parts/index', $data);
    }

    public function new()
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        return view('parts/form', [
            'title'  => 'Tambah Sparepart',
            'part'   => null,
            'action' => '/parts',
        ]);
    }

    public function create()
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $data = $this->request->getPost(['name', 'sell_price', 'stock_qty', 'min_stock']);
        $rules = [
            'name'       => 'required|min_length[2]|max_length[150]',
            'sell_price' => 'required|decimal|greater_than_equal_to[0]',
            'stock_qty'  => 'required|integer|greater_than_equal_to[0]',
            'min_stock'  => 'required|integer|greater_than_equal_to[0]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $initialStock = (int) ($data['stock_qty'] ?? 0);
        $data['stock_qty'] = 0;
        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            if (! $this->parts->insert($data)) {
                throw new \RuntimeException(implode(', ', $this->parts->errors() ?: ['Gagal menyimpan sparepart.']));
            }
            $partId = (int) $this->parts->getInsertID();
            if ($initialStock > 0) {
                $inv = new \App\Services\InventoryService();
                $inv->stockIn($partId, $initialStock, ['note' => 'Stok awal part baru', 'created_by' => auth()->id()], $db);
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            if ($db->transDepth > 0) $db->transRollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        return redirect()->to('/parts')->with('message', 'Sparepart berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $part = $this->parts->find((int) $id);
        if (! $part) {
            return redirect()->to('/parts')->with('error', 'Sparepart tidak ditemukan.');
        }
        return view('parts/form', [
            'title'  => 'Edit Sparepart',
            'part'   => $part,
            'action' => '/parts/' . $part->id . '/update',
        ]);
    }

    public function update($id)
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $part = $this->parts->find((int) $id);
        if (! $part) {
            return redirect()->to('/parts')->with('error', 'Sparepart tidak ditemukan.');
        }
        $data = $this->request->getPost(['name', 'sell_price', 'min_stock']);
        $rules = [
            'name'       => 'required|min_length[2]|max_length[150]',
            'sell_price' => 'required|decimal|greater_than_equal_to[0]',
            'min_stock'  => 'required|integer|greater_than_equal_to[0]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        // stock_qty tidak diubah lewat CRUD master; gunakan InventoryService.
        if (! $this->parts->update((int) $id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->parts->errors());
        }
        return redirect()->to('/parts')->with('message', 'Sparepart berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $part = $this->parts->find((int) $id);
        if (! $part) {
            return redirect()->to('/parts')->with('error', 'Sparepart tidak ditemukan.');
        }
        $this->parts->delete((int) $id);
        return redirect()->to('/parts')->with('message', 'Sparepart berhasil dihapus.');
    }
}
