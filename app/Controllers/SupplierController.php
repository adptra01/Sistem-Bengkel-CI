<?php

namespace App\Controllers;

use App\Models\SupplierModel;

class SupplierController extends BaseController
{
    protected SupplierModel $suppliers;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->suppliers = new SupplierModel();
    }

    private function isOwner(): bool
    {
        $user = auth()->user();
        return $user !== null && $user->inGroup('owner');
    }

    private function ownerOnlyRedirect()
    {
        return redirect()->to('/suppliers')->with('error', 'Akses ditolak. Hanya Owner yang dapat mengelola supplier.');
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $builder = $this->suppliers;
        if ($q !== '') {
            $builder = $builder->groupStart()
                ->like('name', $q)
                ->orLike('phone', $q)
                ->groupEnd();
        }
        $data = [
            'title'     => 'Supplier',
            'suppliers' => $builder->orderBy('name', 'ASC')->paginate(10),
            'pager'     => $this->suppliers->pager,
            'q'         => $q,
            'isOwner'   => $this->isOwner(),
        ];
        return view('suppliers/index', $data);
    }

    public function new()
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        return view('suppliers/form', [
            'title'    => 'Tambah Supplier',
            'supplier' => null,
            'action'   => '/suppliers',
        ]);
    }

    public function create()
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $data = $this->request->getPost(['name', 'phone', 'address']);
        $rules = [
            'name'    => 'required|min_length[2]|max_length[150]',
            'phone'   => 'permit_empty|max_length[30]',
            'address' => 'permit_empty|max_length[255]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if (! $this->suppliers->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->suppliers->errors());
        }
        return redirect()->to('/suppliers')->with('message', 'Supplier berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $supplier = $this->suppliers->find((int) $id);
        if (! $supplier) {
            return redirect()->to('/suppliers')->with('error', 'Supplier tidak ditemukan.');
        }
        return view('suppliers/form', [
            'title'    => 'Edit Supplier',
            'supplier' => $supplier,
            'action'   => '/suppliers/' . $supplier->id . '/update',
        ]);
    }

    public function update($id)
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $supplier = $this->suppliers->find((int) $id);
        if (! $supplier) {
            return redirect()->to('/suppliers')->with('error', 'Supplier tidak ditemukan.');
        }
        $data = $this->request->getPost(['name', 'phone', 'address']);
        $rules = [
            'name'    => 'required|min_length[2]|max_length[150]',
            'phone'   => 'permit_empty|max_length[30]',
            'address' => 'permit_empty|max_length[255]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if (! $this->suppliers->update((int) $id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->suppliers->errors());
        }
        return redirect()->to('/suppliers')->with('message', 'Supplier berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $supplier = $this->suppliers->find((int) $id);
        if (! $supplier) {
            return redirect()->to('/suppliers')->with('error', 'Supplier tidak ditemukan.');
        }
        $this->suppliers->delete((int) $id);
        return redirect()->to('/suppliers')->with('message', 'Supplier berhasil dihapus.');
    }
}
