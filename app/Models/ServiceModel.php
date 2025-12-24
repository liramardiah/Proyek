<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table            = 'services';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'code',
        'name',
        'description',
        'price',
        'unit_label',
        'duration_label',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'id'             => 'permit_empty|is_natural_no_zero',
        'code'           => 'required|min_length[3]|max_length[50]|is_unique[services.code,id,{id}]',
        'name'           => 'required|min_length[3]|max_length[100]',
        'description'    => 'permit_empty|string',
        'price'          => 'required|numeric',
        'unit_label'     => 'permit_empty|max_length[50]',
        'duration_label' => 'permit_empty|max_length[50]',
    ];

    protected $skipValidation = false;

    protected $validationPlaceholders = [
        'id' => 'id',
    ];
}


