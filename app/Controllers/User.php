<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ServiceModel;
use App\Models\PaymentModel;

class User extends BaseController
{
    protected OrderModel $orderModel;
    protected ServiceModel $serviceModel;

    public function __construct()
    {
        $this->orderModel   = new OrderModel();
        $this->serviceModel = new ServiceModel();
    }

    public function orders(): string
    {
        $user = session('user');
        $customerId = $user['customer_id'] ?? null;

        $orders = [];
        if ($customerId) {
            $orders = $this->orderModel
                ->select('orders.*, services.name as service_name, payments.status as payment_status')
                ->join('services', 'services.id = orders.service_id', 'left')
                ->join('payments', 'payments.order_id = orders.id', 'left')
                ->where('orders.customer_id', $customerId)
                ->orderBy('orders.received_date', 'DESC')
                ->findAll();
        }

        return view('user/orders', [
            'title'            => 'Status Pesanan | Laundish',
            'orders'           => $orders,
            'statuses'         => OrderModel::STATUSES,
            'paymentStatuses'  => PaymentModel::STATUSES,
            'user'             => $user,
        ]);
    }
}


