<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ServiceModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Payments extends BaseController
{
    protected PaymentModel $paymentModel;
    protected OrderModel $orderModel;
    protected CustomerModel $customerModel;
    protected ServiceModel $serviceModel;

    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->orderModel   = new OrderModel();
        $this->customerModel = new CustomerModel();
        $this->serviceModel = new ServiceModel();
        helper('form');
    }

    public function index(): string
    {
        $payments = $this->paymentModel
            ->select('payments.*, orders.code as order_code')
            ->join('orders', 'orders.id = payments.order_id', 'left')
            ->orderBy('payments.created_at', 'DESC')
            ->findAll();

        $summary = $this->buildSummary($payments);

        return view('admin/payments/index', [
            'title'        => 'Pembayaran | Laundish',
            'pageTitle'    => 'Pembayaran',
            'pageSubtitle' => 'Kelola transaksi pembayaran',
            'active'       => 'payments',
            'payments'     => $payments,
            'statuses'     => PaymentModel::STATUSES,
            'summary'      => $summary,
        ]);
    }

    public function create(): string
    {
        return view('admin/payments/form', [
            'title'        => 'Tambah Pembayaran | Laundish',
            'pageTitle'    => 'Tambah Pembayaran',
            'pageSubtitle' => 'Catat pembayaran pesanan',
            'active'       => 'payments',
            'payment'      => [
                'code'     => $this->generateCode(),
                'order_id' => '',
                'amount'   => '',
                'status'   => 'pending',
                'method'   => '',
                'paid_at'  => date('Y-m-d'),
            ],
            'orders'      => $this->orderModel->select('id, code')->orderBy('code', 'ASC')->findAll(),
            'statuses'     => PaymentModel::STATUSES,
            'formAction'   => site_url('admin/payments'),
        ]);
    }

    public function store()
    {
        $data = $this->getPayload();

        if (!$this->paymentModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->paymentModel->errors());
        }

        return redirect()->to(site_url('admin/payments'))
            ->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function show(int $id): string
    {
        $payment = $this->paymentModel
            ->select('payments.*, orders.code as order_code')
            ->join('orders', 'orders.id = payments.order_id', 'left')
            ->find($id);

        $this->guardNotFound($payment);

        return view('admin/payments/show', [
            'title'        => 'Detail Pembayaran | Laundish',
            'pageTitle'    => 'Detail Pembayaran',
            'pageSubtitle' => 'Informasi lengkap transaksi pembayaran',
            'active'       => 'payments',
            'payment'      => $payment,
            'statuses'     => PaymentModel::STATUSES,
        ]);
    }

    public function edit(int $id): string
    {
        $payment = $this->paymentModel->find($id);
        $this->guardNotFound($payment);

        return view('admin/payments/form', [
            'title'        => 'Edit Pembayaran | Laundish',
            'pageTitle'    => 'Edit Pembayaran',
            'pageSubtitle' => 'Perbarui status pembayaran',
            'active'       => 'payments',
            'payment'      => $payment,
            'orders'       => $this->orderModel->select('id, code')->orderBy('code', 'ASC')->findAll(),
            'statuses'     => PaymentModel::STATUSES,
            'formAction'   => site_url("admin/payments/{$id}/update"),
        ]);
    }

    public function update(int $id)
    {
        $payment = $this->paymentModel->find($id);
        $this->guardNotFound($payment);

        $data      = $this->getPayload();
        $data['id'] = $id;

        if (!$this->paymentModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->paymentModel->errors());
        }

        return redirect()->to(site_url('admin/payments'))
            ->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $payment = $this->paymentModel->find($id);
        $this->guardNotFound($payment);

        $this->paymentModel->delete($id);

        return redirect()->to(site_url('admin/payments'))
            ->with('success', 'Pembayaran berhasil dihapus.');
    }

    public function print(int $id): string
    {
        $payment = $this->paymentModel
            ->select('payments.*, orders.code as order_code, orders.customer_id, orders.service_id, orders.total_amount, orders.received_date, orders.completed_date')
            ->join('orders', 'orders.id = payments.order_id', 'left')
            ->find($id);

        $this->guardNotFound($payment);

        // Get order details
        $order = null;
        if (!empty($payment['order_id'])) {
            $order = $this->orderModel->find($payment['order_id']);
        }
        
        // Get customer details
        $customer = null;
        if (!empty($payment['customer_id'])) {
            $customer = $this->customerModel->find($payment['customer_id']);
        }

        // Get service details
        $service = null;
        if (!empty($payment['service_id'])) {
            $service = $this->serviceModel->find($payment['service_id']);
        }

        // Compute order-level payment totals so receipt shows accurate totals
        $paymentsForOrder = [];
        $totalPaid = 0.0;
        $totalPending = 0.0;
        $totalUnpaid = 0.0;

        if (!empty($payment['order_id'])) {
            $paymentsForOrder = $this->paymentModel->where('order_id', $payment['order_id'])->findAll();
            foreach ($paymentsForOrder as $p) {
                $amt = (float) $p['amount'];
                if ($p['status'] === 'paid') {
                    $totalPaid += $amt;
                } elseif ($p['status'] === 'pending') {
                    $totalPending += $amt;
                } else {
                    $totalUnpaid += $amt;
                }
            }
        }

        $orderTotal = (float) ($order['total_amount'] ?? 0);
        $outstanding = max(0, $orderTotal - $totalPaid);

        return view('admin/payments/receipt', [
            'payment'          => $payment,
            'order'            => $order,
            'customer'         => $customer,
            'service'          => $service,
            'paymentsForOrder' => $paymentsForOrder,
            'totalPaid'        => $totalPaid,
            'totalPending'     => $totalPending,
            'totalUnpaid'      => $totalUnpaid,
            'outstanding'      => $outstanding,
        ]);
    }

    private function getPayload(): array
    {
        $input = $this->request->getPost();

        return [
            'code'     => trim($input['code'] ?? $this->generateCode()),
            'order_id' => (int) ($input['order_id'] ?? 0),
            'amount'   => $this->normalizeNumber($input['amount'] ?? '0'),
            'status'   => $input['status'] ?? 'pending',
            'method'   => trim($input['method'] ?? ''),
            'paid_at'  => $input['paid_at'] ?? null,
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

    private function buildSummary(array $payments): array
    {
        $totals = [
            'total'   => 0,
            'paid'    => 0,
            'pending' => 0,
        ];

        foreach ($payments as $payment) {
            $amount = (float) $payment['amount'];
            $totals['total'] += $amount;

            if ($payment['status'] === 'paid') {
                $totals['paid'] += $amount;
            } elseif ($payment['status'] === 'pending') {
                $totals['pending'] += $amount;
            }
        }

        $format = static fn ($number) => 'Rp ' . number_format($number, 0, ',', '.');

        return [
            ['label' => 'Total Pembayaran', 'value' => $format($totals['total']), 'accent' => 'text-slate-900'],
            ['label' => 'Pembayaran Lunas', 'value' => $format($totals['paid']), 'accent' => 'text-emerald-500'],
            ['label' => 'Pembayaran Tertunda', 'value' => $format($totals['pending']), 'accent' => 'text-amber-500'],
        ];
    }

    private function generateCode(): string
    {
        $nextNumber = $this->paymentModel->withDeleted()->countAllResults() + 1;
        return 'PAY-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    private function guardNotFound(?array $data): void
    {
        if (!$data) {
            throw PageNotFoundException::forPageNotFound('Pembayaran tidak ditemukan.');
        }
    }
}


