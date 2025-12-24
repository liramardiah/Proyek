<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Customers extends BaseController
{
    protected CustomerModel $customerModel;
    protected UserModel $userModel;

    public function __construct()
    {
        $this->customerModel = new CustomerModel();
        $this->userModel     = new UserModel();
        helper('form');
    }

    public function index(): string
    {
        $q = trim($this->request->getGet('q') ?? '');
        $page = (int) ($this->request->getGet('page') ?? 1);
        // default to 'all' so the table shows all users unless admin chooses a per-page value
        $perPageParam = $this->request->getGet('per_page') ?? 'all';
        $perPageOptions = ['10', '20', '30', '40', '50', '100', 'all'];
        $perPage = in_array($perPageParam, $perPageOptions, true) && $perPageParam !== 'all' ? (int) $perPageParam : 10;

        // Load customers and users
        $customers = $this->customerModel
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Build customer lookup by id
        $customerById = [];
        foreach ($customers as $c) {
            $customerById[$c['id']] = $c;
        }

        // Map all users as primary rows (show all users regardless of linked customer)
        $users = $this->userModel
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $mappedUsers = [];
        $usersCustomerIds = [];
        foreach ($users as $u) {
            $linkedCustomer = null;
            if (!empty($u['customer_id']) && isset($customerById[(int) $u['customer_id']])) {
                $linkedCustomer = $customerById[(int) $u['customer_id']];
                $usersCustomerIds[] = (int) $linkedCustomer['id'];
            }

            // determine code prefix based on role when there is no linked customer
            if (!empty($linkedCustomer)) {
                $codeVal = $linkedCustomer['code'];
            } else {
                $role = $u['role'] ?? 'user';
                switch ($role) {
                    case 'admin':
                        $prefix = 'ADM-';
                        break;
                    case 'karyawan':
                        $prefix = 'KAR-';
                        break;
                    default:
                        $prefix = 'CUST-';
                        break;
                }
                $codeVal = $prefix . str_pad((string) $u['id'], 3, '0', STR_PAD_LEFT);
            }

            $mappedUsers[] = [
                'id' => $linkedCustomer['id'] ?? null,
                'user_id' => $u['id'],
                'code' => $codeVal,
                'name' => $u['name'],
                'phone' => $u['phone'] ?? null,
                'email' => $u['email'] ?? null,
                'role' => $u['role'] ?? 'user',
                'joined_at' => isset($u['created_at']) ? substr($u['created_at'], 0, 10) : null,
                'is_user_only' => empty($linkedCustomer),
            ];
        }

        // Append customers that do not have any user account linked
        $customersWithoutUser = [];
        foreach ($customers as $c) {
            if (!in_array((int) $c['id'], $usersCustomerIds, true)) {
                $customersWithoutUser[] = [
                    'id' => $c['id'],
                    'user_id' => null,
                    'code' => $c['code'],
                    'name' => $c['name'],
                    'phone' => $c['phone'] ?? null,
                    'email' => $c['email'] ?? null,
                    'role' => $c['role'] ?? 'user',
                    'joined_at' => $c['joined_at'] ?? null,
                    'is_user_only' => false,
                ];
            }
        }

        // merge users first, then customers that don't have accounts, and sort: account-only or recent first
        $combined = array_merge($mappedUsers, $customersWithoutUser);
        usort($combined, function ($a, $b) {
            $au = !empty($a['is_user_only']) ? 1 : 0;
            $bu = !empty($b['is_user_only']) ? 1 : 0;
            if ($au !== $bu) {
                // put account-only rows (au=1) before customer-only rows (au=0)
                return $bu <=> $au;
            }

            $da = strtotime($a['joined_at'] ?? '1970-01-01');
            $db = strtotime($b['joined_at'] ?? '1970-01-01');
            return $db <=> $da;
        });

        // apply search filter
        if ($q !== '') {
            $qLower = mb_strtolower($q);
            $combined = array_filter($combined, function ($item) use ($qLower) {
                return (mb_stripos($item['name'] ?? '', $qLower) !== false)
                    || (mb_stripos($item['code'] ?? '', $qLower) !== false)
                    || (mb_stripos($item['email'] ?? '', $qLower) !== false)
                    || (mb_stripos($item['phone'] ?? '', $qLower) !== false);
            });
            // reindex
            $combined = array_values($combined);
        }

        $total = count($combined);

        // If user requested to see all, return entire list (no pagination)
        if (($perPageParam ?? '') === 'all') {
            $paged = $combined;
            $pages = 1;
            $page = 1;
            $perPage = $total ?: 1;
        } else {
            $pages = (int) ceil($total / $perPage);
            $page = max(1, min($page, $pages ?: 1));
            $offset = ($page - 1) * $perPage;
            $paged = array_slice($combined, $offset, $perPage);
        }

        return view('admin/customers/index', [
            'title'        => 'Data Pengguna | Laundish',
            'pageTitle'    => 'Data Pengguna',
            'pageSubtitle' => 'Kelola informasi Pengguna',
            'active'       => 'customers',
            'customers'    => $paged,
            'q'            => $q,
            'page'         => $page,
            'pages'        => $pages,
            'total'        => $total,
            'perPage'      => $perPage,
            'perPageParam' => $perPageParam,
            // Surface latest registrations to make new users visible immediately
            'latestUsers'  => $this->userModel->orderBy('created_at', 'DESC')->findAll(5),
        ]);
    }

    public function create(): string
    {
        $defaultRole = 'user';

        return view('admin/customers/form', [
            'title'        => 'Tambah Pengguna | Laundish',
            'pageTitle'    => 'Tambah Pengguna',
            'pageSubtitle' => 'Masukkan data Pengguna baru',
            'active'       => 'customers',
            'customer'     => [
                'code'      => $this->generateCode($defaultRole),
                'name'      => '',
                'phone'     => '',
                'email'     => '',
                'role'      => $defaultRole,
                'joined_at' => date('Y-m-d'),
            ],
            'formAction'   => site_url('admin/customers'),
        ]);
    }

    public function store()
    {
        $data = $this->getPayload();

        if (!$this->customerModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->customerModel->errors());
        }

        return redirect()->to(site_url('admin/customers'))
            ->with('success', 'Data Pengguna berhasil ditambahkan.');
    }

    public function show(int $id): string
    {
        $customer = $this->customerModel->find($id);
        $this->guardNotFound($customer);

        return view('admin/customers/show', [
            'title'        => 'Detail Pengguna | Laundish',
            'pageTitle'    => 'Detail Pengguna',
            'pageSubtitle' => 'Informasi lengkap Pengguna',
            'active'       => 'customers',
            'customer'     => $customer,
        ]);
    }

    public function edit(int $id): string
    {
        $customer = $this->customerModel->find($id);
        $this->guardNotFound($customer);

        return view('admin/customers/form', [
            'title'        => 'Edit Pengguna | Laundish',
            'pageTitle'    => 'Edit Pengguna',
            'pageSubtitle' => 'Perbarui data Pengguna',
            'active'       => 'customers',
            'customer'     => $customer,
            'formAction'   => site_url("admin/customers/{$id}/update"),
        ]);
    }

    public function update(int $id)
    {
        $customer = $this->customerModel->find($id);
        $this->guardNotFound($customer);

        $data      = $this->getPayload();
        $data['id'] = $id;

        if (!$this->customerModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->customerModel->errors());
        }

        return redirect()->to(site_url('admin/customers'))
            ->with('success', 'Data Pengguna berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $customer = $this->customerModel->find($id);
        $this->guardNotFound($customer);

        $this->customerModel->delete($id);

        return redirect()->to(site_url('admin/customers'))
            ->with('success', 'Data Pengguna berhasil dihapus.');
    }

    private function getPayload(): array
    {
        $input = $this->request->getPost();

        $role = trim($input['role'] ?? 'user');

        // generate or repair code prefix to match role if needed
        $code = trim($input['code'] ?? '');
        $expectedPrefix = match($role) {
            'admin' => 'ADM-',
            'karyawan' => 'KAR-',
            default => 'CUST-',
        };

        if ($code === '' || strpos($code, $expectedPrefix) !== 0) {
            $code = $this->generateCode($role);
        }

        return [
            'code'      => $code,
            'name'      => trim($input['name'] ?? ''),
            'phone'     => trim($input['phone'] ?? ''),
            'email'     => trim($input['email'] ?? ''),
            'role'      => $role,
            'joined_at' => $input['joined_at'] ?? null,
        ];
    }

    private function generateCode(string $role = 'user'): string
    {
        // Use the highest id to determine the next sequential number so codes reflect insertion order
        $last = $this->customerModel->withDeleted()->orderBy('id', 'DESC')->first();
        $nextNumber = ($last['id'] ?? 0) + 1;

        switch ($role) {
            case 'admin':
                $prefix = 'ADM-';
                break;
            case 'karyawan':
                $prefix = 'KAR-';
                break;
            default:
                $prefix = 'CUST-';
                break;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    private function guardNotFound(?array $data): void
    {
        if (!$data) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }
    }
}


