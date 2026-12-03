<?php

namespace App\Controllers;

use App\Models\ServiceModel;

class ServiceController extends BaseController
{
    protected ServiceModel $services;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->services = new ServiceModel();
    }

    private function isOwner(): bool
    {
        $user = auth()->user();
        return $user !== null && $user->inGroup('owner');
    }

    private function ownerOnlyRedirect()
    {
        return redirect()->to('/services')->with('error', 'Akses ditolak. Hanya Owner yang dapat mengelola jasa.');
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $builder = $this->services;
        if ($q !== '') {
            $builder = $builder->like('name', $q);
        }
        $data = [
            'title'    => 'Jasa',
            'services' => $builder->orderBy('name', 'ASC')->paginate(10),
            'pager'    => $this->services->pager,
            'q'        => $q,
            'isOwner'  => $this->isOwner(),
        ];
        return view('services/index', $data);
    }

    public function new()
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        return view('services/form', [
            'title'   => 'Tambah Jasa',
            'service' => null,
            'action'  => '/services',
        ]);
    }

    public function create()
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $data = $this->request->getPost(['name', 'price']);
        $rules = [
            'name'  => 'required|min_length[2]|max_length[150]',
            'price' => 'required|decimal|greater_than_equal_to[0]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if (! $this->services->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->services->errors());
        }
        return redirect()->to('/services')->with('message', 'Jasa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $service = $this->services->find((int) $id);
        if (! $service) {
            return redirect()->to('/services')->with('error', 'Jasa tidak ditemukan.');
        }
        return view('services/form', [
            'title'   => 'Edit Jasa',
            'service' => $service,
            'action'  => '/services/' . $service->id . '/update',
        ]);
    }

    public function update($id)
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $service = $this->services->find((int) $id);
        if (! $service) {
            return redirect()->to('/services')->with('error', 'Jasa tidak ditemukan.');
        }
        $data = $this->request->getPost(['name', 'price']);
        $rules = [
            'name'  => 'required|min_length[2]|max_length[150]',
            'price' => 'required|decimal|greater_than_equal_to[0]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if (! $this->services->update((int) $id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->services->errors());
        }
        return redirect()->to('/services')->with('message', 'Jasa berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! $this->isOwner()) {
            return $this->ownerOnlyRedirect();
        }
        $service = $this->services->find((int) $id);
        if (! $service) {
            return redirect()->to('/services')->with('error', 'Jasa tidak ditemukan.');
        }
        $this->services->delete((int) $id);
        return redirect()->to('/services')->with('message', 'Jasa berhasil dihapus.');
    }
}
