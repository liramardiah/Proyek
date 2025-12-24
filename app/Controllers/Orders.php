<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\OrderModel;
use App\Models\ServiceModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Orders extends BaseController
{
    protected OrderModel $orderModel;
    protected CustomerModel $customerModel;
    protected ServiceModel $serviceModel;
    protected UserModel $userModel;

    public function __construct()
    {
        $this->orderModel    = new OrderModel();
        $this->customerModel = new CustomerModel();
        $this->serviceModel  = new ServiceModel();
        $this->userModel     = new UserModel();
        helper('form');
    }

    public function index(): string
    {
        $q = trim($this->request->getGet('q') ?? '');
        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 10;

        $builder = $this->orderModel
            ->select('orders.*, customers.name as customer_name, services.name as service_name')
            ->join('customers', 'customers.id = orders.customer_id', 'left')
            ->join('services', 'services.id = orders.service_id', 'left');

        if ($q !== '') {
            $builder->groupStart()
                ->like('orders.code', $q)
                ->orLike('customers.name', $q)
                ->orLike('services.name', $q)
            ->groupEnd();
        }

        $total = (int) $builder->countAllResults(false);
        $pages = (int) ceil($total / $perPage);
        $page = max(1, min($page, $pages ?: 1));
        $offset = ($page - 1) * $perPage;

        $orders = $builder->orderBy('orders.received_date', 'DESC')->findAll($perPage, $offset);

        return view('admin/orders/index', [
            'title'        => 'Kelola Pesanan | Laundish',
            'pageTitle'    => 'Kelola Pesanan',
            'pageSubtitle' => 'Pantau dan kelola semua pesanan laundry',
            'active'       => 'orders',
            'orders'       => $orders,
            'statuses'     => OrderModel::STATUSES,
            'q'            => $q,
            'page'         => $page,
            'pages'        => $pages,
            'total'        => $total,
            'perPage'      => $perPage,
        ]);
    }

    public function create(): string
    {
        // customers (existing customer rows with role user and code starting with CUST-)
        $customers = $this->customerModel
            ->where('role', 'user')
            ->like('code', 'CUST-', 'after')
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('admin/orders/form', [
            'title'        => 'Tambah Pesanan | Laundish',
            'pageTitle'    => 'Tambah Pesanan',
            'pageSubtitle' => 'Catat pesanan baru',
            'active'       => 'orders',
            'order'        => [
                'code'           => $this->generateCode(),
                'customer_id'    => '',
                'service_id'     => '',
                'status'         => 'pending',
                'received_date'  => date('Y-m-d'),
                'completed_date' => '',
                'weight'         => '',
                'total_amount'   => '',
                'notes'          => '',
            ],
            'customers'    => $customers,
            'services'     => $this->serviceModel->orderBy('name', 'ASC')->findAll(),
            'statuses'     => OrderModel::STATUSES,
            'formAction'   => site_url('admin/orders'),
        ]);
    }

    public function store()
    {
        $data = $this->getPayload();

        // only allow orders for customers with role 'user'
        $customer = $this->customerModel->find((int) $data['customer_id']);
        if (!$customer || ($customer['role'] ?? '') !== 'user') {
            return redirect()->back()->withInput()->with('errors', ['Pelanggan tidak valid. Hanya pelanggan (role Customer) yang bisa ditambahkan pesanan.']);
        }

        if (!$this->orderModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->orderModel->errors());
        }

        return redirect()->to(site_url('admin/orders'))
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    public function show(int $id): string
    {
        $order = $this->orderModel
            ->select('orders.*, customers.name as customer_name, customers.code as customer_code, services.name as service_name')
            ->join('customers', 'customers.id = orders.customer_id', 'left')
            ->join('services', 'services.id = orders.service_id', 'left')
            ->find($id);

        $this->guardNotFound($order);

        return view('admin/orders/show', [
            'title'        => 'Detail Pesanan | Laundish',
            'pageTitle'    => 'Detail Pesanan',
            'pageSubtitle' => 'Informasi lengkap pesanan',
            'active'       => 'orders',
            'order'        => $order,
            'statuses'     => OrderModel::STATUSES,
        ]);
    }

    public function edit(int $id): string
    {
        $order = $this->orderModel->find($id);
        $this->guardNotFound($order);

        // customers available for selection: role user with code CUST-
        $customers = $this->customerModel
            ->where('role', 'user')
            ->like('code', 'CUST-', 'after')
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('admin/orders/form', [
            'title'        => 'Edit Pesanan | Laundish',
            'pageTitle'    => 'Edit Pesanan',
            'pageSubtitle' => 'Perbarui data pesanan',
            'active'       => 'orders',
            'order'        => $order,
            'customers'    => $customers,
            'services'     => $this->serviceModel->orderBy('name', 'ASC')->findAll(),
            'statuses'     => OrderModel::STATUSES,
            'formAction'   => site_url("admin/orders/{$id}/update"),
        ]);
    }

    public function update(int $id)
    {
        $order = $this->orderModel->find($id);
        $this->guardNotFound($order);

        $data      = $this->getPayload();
        $data['id'] = $id;

        // only allow orders for customers with role 'user'
        $customer = $this->customerModel->find((int) $data['customer_id']);
        if (!$customer || ($customer['role'] ?? '') !== 'user') {
            return redirect()->back()->withInput()->with('errors', ['Pelanggan tidak valid. Hanya pelanggan (role Customer) yang bisa ditambahkan pesanan.']);
        }

        if (!$this->orderModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->orderModel->errors());
        }

        return redirect()->to(site_url('admin/orders'))
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $order = $this->orderModel->find($id);
        $this->guardNotFound($order);

        $this->orderModel->delete($id);

        return redirect()->to(site_url('admin/orders'))
            ->with('success', 'Pesanan berhasil dihapus.');
    }

    private function getPayload(): array
    {
        $input = $this->request->getPost();

        $serviceId = (int) ($input['service_id'] ?? 0);
        // weight may be decimal (kg)
        $weightRaw = $input['weight'] ?? '0';
        $weight = (float) $this->normalizeNumber($weightRaw);

        // if weight provided and service selected, prefer computed total
        $total = $this->normalizeNumber($input['total_amount'] ?? '0');
        if ($serviceId && $weight > 0) {
            $service = $this->serviceModel->find($serviceId);
            $price = (float) ($service['price'] ?? 0);
            $computed = $price * $weight;
            $total = (string) $computed;
        }

        // customer selection expected to be 'c{customer_id}' (we disallow selecting account-only users here)
        $customerInput = $input['customer_id'] ?? '';
        $customerId = 0;

        if (is_string($customerInput) && strlen($customerInput) > 0) {
            if ($customerInput[0] === 'c') {
                $customerId = (int) substr($customerInput, 1);
            } else {
                // invalid selection (account-only users are not allowed here)
                $customerId = 0;
            }
        } else {
            $customerId = (int) $customerInput;
        }

        return [
            'code'           => trim($input['code'] ?? $this->generateCode()),
            'customer_id'    => $customerId,
            'service_id'     => $serviceId,
            'status'         => $input['status'] ?? 'pending',
            'received_date'  => $input['received_date'] ?? '',
            'completed_date' => $input['completed_date'] ?? null,
            'weight'         => $weight > 0 ? $weight : null,
            'total_amount'   => $total,
            'notes'          => trim($input['notes'] ?? ''),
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
        $nextNumber = $this->orderModel->withDeleted()->countAllResults() + 1;
        return 'ORD-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    private function guardNotFound(?array $data): void
    {
        if (!$data) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }
    }
}


