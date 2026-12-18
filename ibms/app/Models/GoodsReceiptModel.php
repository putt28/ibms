<?php

namespace App\Models;

use CodeIgniter\Model;

class GoodsReceiptModel extends Model
{
    protected $table = 'goods_receipts';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'company_id',
        'receipt_number',
        'purchase_order_id',
        'received_date',
        'notes',
        'received_by',
        'created_at',
    ];

    protected $useTimestamps = false;
}
