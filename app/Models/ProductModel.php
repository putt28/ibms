<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'company_id',
        'category_id',
        'unit_id',
        'product_code',
        'product_name',
        'purchase_price',
        'selling_price',
        'average_cost',
        'current_stock',
        'minimum_stock',
        'description',
        'status'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
}
