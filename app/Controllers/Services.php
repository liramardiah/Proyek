<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Services extends BaseController
{
    protected ServiceModel $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
        helper('form');
    }

    public function index(): string
    {
        $services = $this->serviceModel
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('admin/services/index', [
            'title'        => 'Layanan Laundry | Laundish',
            'pageTitle'    => 'Layanan Laundry',
            'pageSubtitle' => 'Kelola jenis layanan dan harga',
            'active'       => 'services',
            'services'     => $services,
        ]);
    }

    public function create(): string
    {
        return view('admin/services/form', [
            'title'        => 'Tambah Layanan | Laundish',
            'pageTitle'    => 'Tambah Layanan',
            'pageSubtitle' => 'Masukkan data layanan baru',
            'active'       => 'services',
            'service'      => [
                'code'           => $this->generateCode(),
                'name'           => '',
                'description'    => '',
                'price'          => '',
                'unit_label'     => 'kg',
                'duration_label' => '',
            ],
            'formAction'   => site_url('admin/services'),
        ]);
    }

    public function store()
    {
        $data = $this->getPayload();

        if (!$this->serviceModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->serviceModel->errors());
        }

        return redirect()->to(site_url('admin/services'))
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function show(int $id): string
    {
        $service = $this->serviceModel->find($id);
        $this->guardNotFound($service);

        return view('admin/services/show', [
            'title'        => 'Detail Layanan | Laundish',
            'pageTitle'    => 'Detail Layanan',
            'pageSubtitle' => 'Informasi lengkap layanan',
            'active'       => 'services',
            'service'      => $service,
        ]);
    }

    public function edit(int $id): string
    {
        $service = $this->serviceModel->find($id);
        $this->guardNotFound($service);

        return view('admin/services/form', [
            'title'        => 'Edit Layanan | Laundish',
            'pageTitle'    => 'Edit Layanan',
            'pageSubtitle' => 'Perbarui data layanan',
            'active'       => 'services',
            'service'      => $service,
            'formAction'   => site_url("admin/services/{$id}/update"),
        ]);
    }

    public function update(int $id)
    {
        $service = $this->serviceModel->find($id);
        $this->guardNotFound($service);

        $data      = $this->getPayload();
        $data['id'] = $id;

        if (!$this->serviceModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->serviceModel->errors());
        }

        return redirect()->to(site_url('admin/services'))
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $service = $this->serviceModel->find($id);
        $this->guardNotFound($service);

        $this->serviceModel->delete($id);

        return redirect()->to(site_url('admin/services'))
            ->with('success', 'Layanan berhasil dihapus.');
    }

    private function getPayload(): array
    {
        $input = $this->request->getPost();

        return [
            'code'           => trim($input['code'] ?? $this->generateCode()),
            'name'           => trim($input['name'] ?? ''),
            'description'    => trim($input['description'] ?? ''),
            'price'          => $this->normalizeNumber($input['price'] ?? '0'),
            'unit_label'     => trim($input['unit_label'] ?? 'kg'),
            'duration_label' => trim($input['duration_label'] ?? ''),
        ];
    }

    private function normalizeNumber(string $value): string
    {
        $clean = preg_replace('/[^0-9.,]/', '', $value);
        if ($clean === '' || $clean === null) {
            return '0';
        }

        $lastComma = strrpos($clean, ',');
        $lastDot   = strrpos($clean, '.');
        $decimalPos = max($lastComma === false ? -1 : $lastComma, $lastDot === false ? -1 : $lastDot);

        if ($decimalPos === -1) {
            return str_replace(['.', ','], '', $clean);
        }

        $integer = substr($clean, 0, $decimalPos);
        $decimal = substr($clean, $decimalPos + 1);

        $integer = str_replace(['.', ','], '', $integer);
        $decimal = preg_replace('/[^0-9]/', '', $decimal);

        return $integer . '.' . $decimal;
    }

    private function generateCode(): string
    {
        $nextNumber = $this->serviceModel->withDeleted()->countAllResults() + 1;
        return 'SRV-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    private function guardNotFound(?array $data): void
    {
        if (!$data) {
            throw PageNotFoundException::forPageNotFound('Layanan tidak ditemukan.');
        }
    }
}


