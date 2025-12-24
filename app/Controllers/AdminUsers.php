<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CustomerModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class AdminUsers extends BaseController
{
    protected UserModel $userModel;
    protected CustomerModel $customerModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->customerModel = new CustomerModel();
        helper('form');
    }

    public function show(int $id): string
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        $customer = null;
        if (!empty($user['customer_id'])) {
            $customer = $this->customerModel->find($user['customer_id']);
        }

        return view('admin/users/show', [
            'title' => 'Detail Akun | Laundish',
            'pageTitle' => 'Detail Akun',
            'pageSubtitle' => 'Informasi lengkap akun pengguna',
            'active' => 'customers',
            'user' => $user,
            'customer' => $customer,
        ]);
    }

    public function edit(int $id): string
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        return view('admin/users/form', [
            'title' => 'Edit Akun | Laundish',
            'pageTitle' => 'Edit Akun',
            'pageSubtitle' => 'Perbarui data akun',
            'active' => 'customers',
            'user' => $user,
            'formAction' => site_url("admin/users/{$id}/update"),
        ]);
    }

    public function update(int $id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        $input = $this->request->getPost();

        $data = [
            'id' => $id,
            'name' => trim($input['name'] ?? ''),
            'username' => trim($input['username'] ?? ''),
            'email' => trim($input['email'] ?? ''),
            'phone' => trim($input['phone'] ?? ''),
            'role' => trim($input['role'] ?? ($user['role'] ?? 'user')),
        ];

        if (empty($data['name']) || empty($data['username'])) {
            return redirect()->back()->withInput()->with('errors', ['Nama dan username wajib diisi.']);
        }

        $existing = $this->userModel->where('username', $data['username'])->first();
        if ($existing && (int) $existing['id'] !== (int) $id) {
            return redirect()->back()->withInput()->with('errors', ['Username sudah digunakan oleh akun lain.']);
        }

        if (!$this->userModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
        }

        // if role is user and user has no customer, create one
        $updatedUser = $this->userModel->find($id);
        if (($data['role'] ?? '') === 'user' && empty($updatedUser['customer_id'])) {
            $customerId = $this->customerModel->insert([
                'code' => 'USR-' . str_pad((string) $id, 3, '0', STR_PAD_LEFT),
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'] ?? null,
                'joined_at' => date('Y-m-d'),
            ], true);
            if ($customerId) {
                $this->userModel->update($id, ['customer_id' => $customerId]);
            }
        }

        return redirect()->to(site_url('admin/customers'))->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        $this->userModel->delete($id);

        return redirect()->to(site_url('admin/customers'))->with('success', 'Akun berhasil dihapus.');
    }
}
