<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table            = 'customers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'code',
        'name',
        'phone',
        'email',
        'address',
        'joined_at',
        'role',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'id'       => 'permit_empty|is_natural_no_zero',
        'code'      => 'required|min_length[3]|max_length[50]|is_unique[customers.code,id,{id}]',
        'name'      => 'required|min_length[3]|max_length[100]',
        'phone'     => 'permit_empty|max_length[20]',
        'email'     => 'permit_empty|valid_email|max_length[100]|is_unique[customers.email,id,{id}]',
        'address'   => 'permit_empty|string',
        'joined_at' => 'permit_empty|valid_date',
        'role'      => 'required|in_list[admin,karyawan,user]',
    ];

    protected $skipValidation = false;

    protected $validationPlaceholders = [
        'id' => 'id',
    ];
}


