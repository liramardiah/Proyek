<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'code',
        'order_id',
        'amount',
        'status',
        'method',
        'paid_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'id'       => 'permit_empty|is_natural_no_zero',
        'code'     => 'required|min_length[3]|max_length[50]|is_unique[payments.code,id,{id}]',
        'order_id' => 'required|integer',
        'amount'   => 'required|numeric',
        'status'   => 'required|max_length[20]',
        'method'   => 'permit_empty|max_length[50]',
        'paid_at'  => 'permit_empty|valid_date',
    ];

    protected $validationPlaceholders = [
        'id' => 'id',
    ];

    protected $skipValidation = false;

    public const STATUSES = [
        'paid'    => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-600'],
        'pending' => ['label' => 'Pending', 'class' => 'bg-amber-100 text-amber-600'],
        'unpaid'  => ['label' => 'Belum Bayar', 'class' => 'bg-rose-100 text-rose-600'],
    ];
}


