<?php

namespace App\Models;

use CodeIgniter\Model;

class SalesItemModel extends Model
{
    protected $table = 'sales_items';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'company_id',
        'sales_id',
        'product_id',
        'quantity',
        'selling_price',
        'cost_price',
        'subtotal'
    ];

    protected $useTimestamps = false;
}
