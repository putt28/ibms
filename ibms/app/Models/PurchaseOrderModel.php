<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseOrderModel extends Model
{
    protected $table = 'purchase_orders';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'company_id',
        'po_number',
        'supplier_id',
        'order_date',
        'expected_date',
        'total_amount',
        'status',
        'notes',
        'created_by',
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
}
