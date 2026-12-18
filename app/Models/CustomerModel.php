<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'company_id',
        'customer_code',
        'customer_name',
        'phone',
        'email',
        'address',
        'status',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = false;
}
