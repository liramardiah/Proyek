<?php

namespace App\Controllers;

use App\Models\RegistrationModel;
use App\Models\ServiceModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Registrations extends BaseController
{
    protected RegistrationModel $registrationModel;
    protected ServiceModel $serviceModel;

    public function __construct()
    {
        $this->registrationModel = new RegistrationModel();
        $this->serviceModel      = new ServiceModel();
        helper('form');
    }

    public function index(): string
    {
        $registrations = $this->registrationModel
            ->select('registrations.*, services.name as service_name')
            ->join('services', 'services.id = registrations.service_id', 'left')
            ->orderBy('registrations.created_at', 'DESC')
            ->findAll();

        return view('admin/registration/index', [
            'title'         => 'Pendaftaran | Laundish',
            'pageTitle'     => 'Pendaftaran',
            'pageSubtitle'  => 'Daftarkan Pengguna baru untuk layanan berlangganan',
            'active'        => 'registration',
            'registrations' => $registrations,
            'services'      => $this->serviceModel->orderBy('name', 'ASC')->findAll(),
            'statuses'      => RegistrationModel::STATUSES,
        ]);
    }

    public function create(): string
    {
        return view('admin/registration/form', [
            'title'        => 'Form Pendaftaran | Laundish',
            'pageTitle'    => 'Form Pendaftaran',
            'pageSubtitle' => 'Lengkapi data Pengguna untuk membuat akun baru',
            'active'       => 'registration',
            'registration' => [
                'name'       => '',
                'email'      => '',
                'phone'      => '',
                'address'    => '',
                'service_id' => '',
                'join_date'  => date('Y-m-d'),
                'status'     => 'pending',
            ],
            'services'    => $this->serviceModel->orderBy('name', 'ASC')->findAll(),
            'statuses'    => RegistrationModel::STATUSES,
            'formAction'  => site_url('admin/registration'),
        ]);
    }

    public function store()
    {
        $data = $this->getPayload();

        if (!$this->registrationModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->registrationModel->errors());
        }

        return redirect()->to(site_url('admin/registration'))
            ->with('success', 'Pendaftaran berhasil disimpan.');
    }

    public function show(int $id): string
    {
        $registration = $this->registrationModel
            ->select('registrations.*, services.name as service_name')
            ->join('services', 'services.id = registrations.service_id', 'left')
            ->find($id);

        $this->guardNotFound($registration);

        return view('admin/registration/show', [
            'title'        => 'Detail Pendaftaran | Laundish',
            'pageTitle'    => 'Detail Pendaftaran',
            'pageSubtitle' => 'Rincian pendaftaran Pengguna',
            'active'       => 'registration',
            'registration' => $registration,
            'statuses'     => RegistrationModel::STATUSES,
        ]);
    }

    public function edit(int $id): string
    {
        $registration = $this->registrationModel->find($id);
        $this->guardNotFound($registration);

        return view('admin/registration/form', [
            'title'        => 'Edit Pendaftaran | Laundish',
            'pageTitle'    => 'Edit Pendaftaran',
            'pageSubtitle' => 'Perbarui data pendaftaran Pengguna',
            'active'       => 'registration',
            'registration' => $registration,
            'services'     => $this->serviceModel->orderBy('name', 'ASC')->findAll(),
            'statuses'     => RegistrationModel::STATUSES,
            'formAction'   => site_url("admin/registration/{$id}/update"),
        ]);
    }

    public function update(int $id)
    {
        $registration = $this->registrationModel->find($id);
        $this->guardNotFound($registration);

        $data      = $this->getPayload();
        $data['id'] = $id;

        if (!$this->registrationModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->registrationModel->errors());
        }

        return redirect()->to(site_url('admin/registration'))
            ->with('success', 'Pendaftaran berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $registration = $this->registrationModel->find($id);
        $this->guardNotFound($registration);

        $this->registrationModel->delete($id);

        return redirect()->to(site_url('admin/registration'))
            ->with('success', 'Pendaftaran berhasil dihapus.');
    }

    private function getPayload(): array
    {
        $input = $this->request->getPost();

        return [
            'name'       => trim($input['name'] ?? ''),
            'email'      => trim($input['email'] ?? ''),
            'phone'      => trim($input['phone'] ?? ''),
            'address'    => trim($input['address'] ?? ''),
            'service_id' => $input['service_id'] ? (int) $input['service_id'] : null,
            'join_date'  => $input['join_date'] ?? null,
            'status'     => $input['status'] ?? 'pending',
        ];
    }

    private function guardNotFound(?array $data): void
    {
        if (!$data) {
            throw PageNotFoundException::forPageNotFound('Pendaftaran tidak ditemukan.');
        }
    }
}


