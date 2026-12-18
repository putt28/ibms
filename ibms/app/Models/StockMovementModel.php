<?php

namespace App\Models;

use CodeIgniter\Model;

class StockMovementModel extends Model
{
    protected $table = 'stock_movements';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'company_id',
        'product_id',
        'reference_type',
        'reference_id',
        'movement_type',
        'quantity_in',
        'quantity_out',
        'unit_cost',
        'balance_qty',
        'balance_value',
        'notes',
        'created_by',
        'created_at'
    ];

    protected $useTimestamps = false;
}
