<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\VehicleModel;

class VehicleController extends BaseController
{
    protected VehicleModel $vehicles;
    protected CustomerModel $customers;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->vehicles  = new VehicleModel();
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
        $builder = $this->vehicles
            ->select('vehicles.*, customers.name as customer_name')
            ->join('customers', 'customers.id = vehicles.customer_id', 'left');
        if ($q !== '') {
            $builder->groupStart()
                ->like('vehicles.plate_number', $q)
                ->orLike('vehicles.brand', $q)
                ->orLike('vehicles.model', $q)
                ->orLike('customers.name', $q)
                ->groupEnd();
        }
        $data = [
            'title'    => 'Kendaraan',
            'vehicles' => $builder->orderBy('vehicles.id', 'DESC')->paginate(10),
            'pager'    => $this->vehicles->pager,
            'q'        => $q,
            'isOwner'  => $this->isOwner(),
        ];
        return view('vehicles/index', $data);
    }

    public function new()
    {
        return view('vehicles/form', [
            'title'     => 'Tambah Kendaraan',
            'vehicle'   => null,
            'customers' => $this->customers->orderBy('name', 'ASC')->findAll(),
            'action'    => '/vehicles',
        ]);
    }

    public function create()
    {
        $data = $this->request->getPost(['customer_id', 'plate_number', 'brand', 'model']);
        $rules = [
            'customer_id'  => 'required|is_natural_no_zero',
            'plate_number' => 'required|min_length[2]|max_length[30]',
            'brand'        => 'permit_empty|max_length[100]',
            'model'        => 'permit_empty|max_length[100]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if (! $this->customers->find((int) $data['customer_id'])) {
            return redirect()->back()->withInput()->with('errors', ['customer_id' => 'Pelanggan tidak ditemukan.']);
        }
        if (! $this->vehicles->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->vehicles->errors());
        }
        return redirect()->to('/vehicles')->with('message', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $vehicle = $this->vehicles->find((int) $id);
        if (! $vehicle) {
            return redirect()->to('/vehicles')->with('error', 'Kendaraan tidak ditemukan.');
        }
        return view('vehicles/form', [
            'title'     => 'Edit Kendaraan',
            'vehicle'   => $vehicle,
            'customers' => $this->customers->orderBy('name', 'ASC')->findAll(),
            'action'    => '/vehicles/' . $vehicle->id . '/update',
        ]);
    }

    public function update($id)
    {
        $vehicle = $this->vehicles->find((int) $id);
        if (! $vehicle) {
            return redirect()->to('/vehicles')->with('error', 'Kendaraan tidak ditemukan.');
        }
        $data = $this->request->getPost(['customer_id', 'plate_number', 'brand', 'model']);
        $rules = [
            'customer_id'  => 'required|is_natural_no_zero',
            'plate_number' => 'required|min_length[2]|max_length[30]',
            'brand'        => 'permit_empty|max_length[100]',
            'model'        => 'permit_empty|max_length[100]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if (! $this->customers->find((int) $data['customer_id'])) {
            return redirect()->back()->withInput()->with('errors', ['customer_id' => 'Pelanggan tidak ditemukan.']);
        }
        if (! $this->vehicles->update((int) $id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->vehicles->errors());
        }
        return redirect()->to('/vehicles')->with('message', 'Kendaraan berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! $this->isOwner()) {
            return redirect()->to('/vehicles')->with('error', 'Akses ditolak. Hanya Owner yang dapat menghapus kendaraan.');
        }
        $vehicle = $this->vehicles->find((int) $id);
        if (! $vehicle) {
            return redirect()->to('/vehicles')->with('error', 'Kendaraan tidak ditemukan.');
        }
        $this->vehicles->delete((int) $id);
        return redirect()->to('/vehicles')->with('message', 'Kendaraan berhasil dihapus.');
    }
}
