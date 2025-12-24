<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'code',
        'customer_id',
        'service_id',
        'status',
        'received_date',
        'completed_date',
        'weight',
        'total_amount',
        'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'id'             => 'permit_empty|is_natural_no_zero',
        'code'           => 'required|min_length[3]|max_length[50]|is_unique[orders.code,id,{id}]',
        'customer_id'    => 'required|integer',
        'service_id'     => 'required|integer',
        'status'         => 'required|max_length[20]',
        'received_date'  => 'required|valid_date',
        'completed_date' => 'permit_empty|valid_date',
        'weight'         => 'permit_empty|numeric',
        'total_amount'   => 'required|numeric',
        'notes'          => 'permit_empty|string',
    ];

    protected $validationPlaceholders = [
        'id' => 'id',
    ];

    protected $skipValidation = false;

    public const STATUSES = [
        'pending' => [
            'label' => 'Pending',
            'class' => 'bg-amber-100 text-amber-600',
        ],
        'process' => [
            'label' => 'Proses',
            'class' => 'bg-sky-100 text-sky-600',
        ],
        'completed' => [
            'label' => 'Selesai',
            'class' => 'bg-emerald-100 text-emerald-600',
        ],
    ];
}


