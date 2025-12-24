<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;

class Admin extends BaseController
{
    protected OrderModel $orderModel;
    protected PaymentModel $paymentModel;
    protected CustomerModel $customerModel;

    public function __construct()
    {
        $this->orderModel    = new OrderModel();
        $this->paymentModel  = new PaymentModel();
        $this->customerModel = new CustomerModel();
    }

    public function dashboard(): string
    {
        $orders = $this->orderModel
            ->select('orders.*, customers.name as customer, services.name as service')
            ->join('customers', 'customers.id = orders.customer_id', 'left')
            ->join('services', 'services.id = orders.service_id', 'left')
            ->orderBy('orders.updated_at', 'DESC')
            ->orderBy('orders.created_at', 'DESC')
            ->findAll(5);

        $latestOrders = array_map(static function ($row) {
            $statusMap = \App\Models\OrderModel::STATUSES;
            $status    = $statusMap[$row['status']] ?? ['label' => ucfirst($row['status']), 'class' => 'bg-slate-100 text-slate-600'];
            return [
                'code'        => $row['code'],
                'customer'    => $row['customer'] ?? '-',
                'service'     => $row['service'] ?? '-',
                'status'      => $status['label'],
                'statusColor' => $status['class'],
                'total'       => 'Rp ' . number_format((float) $row['total_amount'], 0, ',', '.'),
            ];
        }, $orders);

        $totalOrders     = $this->orderModel->countAllResults();
        $completedOrders = $this->orderModel->where('status', 'completed')->countAllResults();
        $activeCustomers = $this->customerModel->countAllResults();
        $totalRevenue    = (float) ($this->paymentModel->selectSum('amount')->where('status', 'paid')->first()['amount'] ?? 0);

        // Build recent activity from latest order updates
        $activityRows = $this->orderModel
            ->select('orders.code, orders.status, orders.updated_at')
            ->orderBy('orders.updated_at', 'DESC')
            ->findAll(5);

        $activities = array_map(static function ($row) {
            $statusMap = [
                'pending'   => ['label' => 'masuk', 'icon' => 'ri-shopping-bag-3-line', 'color' => 'text-amber-500'],
                'process'   => ['label' => 'diproses', 'icon' => 'ri-time-line', 'color' => 'text-sky-500'],
                'completed' => ['label' => 'selesai', 'icon' => 'ri-check-line', 'color' => 'text-emerald-500'],
            ];
            $meta   = $statusMap[$row['status']] ?? ['label' => $row['status'], 'icon' => 'ri-information-line', 'color' => 'text-slate-500'];
            $time   = $row['updated_at'] ? date('d M H:i', strtotime($row['updated_at'])) : '-';
            return [
                'label' => "Pesanan {$row['code']} {$meta['label']}",
                'time'  => $time,
                'icon'  => $meta['icon'],
                'color' => $meta['color'],
            ];
        }, $activityRows);

        $stats = [
            ['label' => 'Total Pesanan', 'value' => number_format($totalOrders, 0, ',', '.'), 'icon' => 'ri-shopping-cart-line', 'accent' => 'bg-yellow-100 text-yellow-600'],
            ['label' => 'Total Pendapatan', 'value' => 'Rp ' . number_format($totalRevenue, 0, ',', '.'), 'icon' => 'ri-money-dollar-circle-line', 'accent' => 'bg-green-100 text-green-600'],
            ['label' => 'Pengguna Aktif', 'value' => number_format($activeCustomers, 0, ',', '.'), 'icon' => 'ri-user-smile-line', 'accent' => 'bg-sky-100 text-sky-600'],
            ['label' => 'Pesanan Selesai', 'value' => number_format($completedOrders, 0, ',', '.'), 'icon' => 'ri-checkbox-circle-line', 'accent' => 'bg-emerald-100 text-emerald-600'],
        ];

        return view('admin/dashboard', [
            'stats'        => $stats,
            'latestOrders' => $latestOrders,
            'activities'   => $activities,
        ]);
    }

    public function payments(): string
    {
        return view('admin/payments');
    }

    public function reports(): string
    {
        return view('admin/reports');
    }

    public function customers(): string
    {
        return view('admin/customers');
    }

    public function orders(): string
    {
        return view('admin/orders');
    }

    public function services(): string
    {
        return view('admin/services');
    }

    public function registration(): string
    {
        return view('admin/registration');
    }
}









