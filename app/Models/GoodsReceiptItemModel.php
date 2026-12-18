<?php

namespace App\Models;

use CodeIgniter\Model;

class GoodsReceiptItemModel extends Model
{
    protected $table = 'goods_receipt_items';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'company_id',
        'goods_receipt_id',
        'purchase_order_item_id',
        'product_id',
        'quantity',
        'unit_cost',
        'subtotal',
    ];

    protected $useTimestamps = false;
}
