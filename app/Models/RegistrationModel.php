<?php

namespace App\Models;

use CodeIgniter\Model;

class RegistrationModel extends Model
{
    protected $table            = 'registrations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'name',
        'email',
        'phone',
        'address',
        'service_id',
        'join_date',
        'status',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'name'       => 'required|min_length[3]|max_length[100]',
        'email'      => 'permit_empty|valid_email|max_length[100]',
        'phone'      => 'permit_empty|max_length[20]',
        'address'    => 'permit_empty|string',
        'service_id' => 'permit_empty|integer',
        'join_date'  => 'permit_empty|valid_date',
        'status'     => 'permit_empty|max_length[20]',
    ];

    protected $skipValidation = false;

    public const STATUSES = [
        'pending' => ['label' => 'Pending', 'class' => 'bg-amber-100 text-amber-600'],
        'active'  => ['label' => 'Aktif', 'class' => 'bg-emerald-100 text-emerald-600'],
        'closed'  => ['label' => 'Ditutup', 'class' => 'bg-rose-100 text-rose-600'],
    ];
}


