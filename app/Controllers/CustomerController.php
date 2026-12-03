<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class CustomerController extends BaseController
{
    protected CustomerModel $customers;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->customers = new CustomerModel();
    }

    private function isOwner(): bool
    {
        $user = auth()->user();
        return $user !== null && $user->inGroup('owner');
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $builder = $this->customers;
        if ($q !== '') {
            $builder = $builder->groupStart()
                ->like('name', $q)
                ->orLike('phone', $q)
                ->groupEnd();
        }
        $data = [
            'title'     => 'Pelanggan',
            'customers' => $builder->orderBy('name', 'ASC')->paginate(10),
            'pager'     => $this->customers->pager,
            'q'         => $q,
            'isOwner'   => $this->isOwner(),
        ];
        return view('customers/index', $data);
    }

    public function new()
    {
        return view('customers/form', [
            'title'    => 'Tambah Pelanggan',
            'customer' => null,
            'action'   => '/customers',
        ]);
    }

    public function create()
    {
        $data = $this->request->getPost(['name', 'phone']);
        if (! $this->customers->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->customers->errors());
        }
        return redirect()->to('/customers')->with('message', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $customer = $this->customers->find((int) $id);
        if (! $customer) {
            return redirect()->to('/customers')->with('error', 'Pelanggan tidak ditemukan.');
        }
        return view('customers/form', [
            'title'    => 'Edit Pelanggan',
            'customer' => $customer,
            'action'   => '/customers/' . $customer->id . '/update',
        ]);
    }

    public function update($id)
    {
        $customer = $this->customers->find((int) $id);
        if (! $customer) {
            return redirect()->to('/customers')->with('error', 'Pelanggan tidak ditemukan.');
        }
        $data = $this->request->getPost(['name', 'phone']);
        $data['id'] = (int) $id;
        if (! $this->customers->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->customers->errors());
        }
        return redirect()->to('/customers')->with('message', 'Pelanggan berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! $this->isOwner()) {
            return redirect()->to('/customers')->with('error', 'Akses ditolak. Hanya Owner yang dapat menghapus pelanggan.');
        }
        $customer = $this->customers->find((int) $id);
        if (! $customer) {
            return redirect()->to('/customers')->with('error', 'Pelanggan tidak ditemukan.');
        }
        $this->customers->delete((int) $id);
        return redirect()->to('/customers')->with('message', 'Pelanggan berhasil dihapus.');
    }
}
