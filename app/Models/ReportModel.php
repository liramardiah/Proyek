<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    protected $table            = 'reports';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'code',
        'period_label',
        'start_date',
        'end_date',
        'orders_count',
        'revenue_amount',
        'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'id'             => 'permit_empty|is_natural_no_zero',
        'code'           => 'required|min_length[3]|max_length[50]|is_unique[reports.code,id,{id}]',
        'period_label'   => 'required|min_length[3]|max_length[100]',
        'start_date'     => 'required|valid_date',
        'end_date'       => 'required|valid_date',
        'orders_count'   => 'required|integer|greater_than_equal_to[0]',
        'revenue_amount' => 'required|numeric',
        'notes'          => 'permit_empty|string',
    ];

    protected $skipValidation = false;

    protected $validationPlaceholders = [
        'id' => 'id',
    ];

    public function getSummary(?array $reports = null): array
    {
        $reports ??= $this->select('orders_count, revenue_amount')->findAll();
        $totalOrders = array_sum(array_column($reports, 'orders_count'));
        $totalRevenue = array_sum(array_column($reports, 'revenue_amount'));
        $averageOrders = count($reports) > 0 ? round($totalOrders / count($reports), 2) : 0;

        return [
            [
                'label' => 'Total Pesanan',
                'value' => number_format($totalOrders),
            ],
            [
                'label' => 'Total Pendapatan',
                'value' => 'Rp ' . number_format($totalRevenue, 0, ',', '.'),
            ],
            [
                'label' => 'Rata-rata Pesanan',
                'value' => $averageOrders . ' / periode',
            ],
        ];
    }
}


