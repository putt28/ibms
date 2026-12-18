<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGoodsReceiptItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'goods_receipt_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],
            'purchase_order_item_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],
            'product_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],
            'quantity' => [
                'type' => 'DECIMAL',
                'constraint' => '18,3',
                'default' => 0,
            ],
            'unit_cost' => [
                'type' => 'DECIMAL',
                'constraint' => '18,2',
                'default' => 0,
            ],
            'subtotal' => [
                'type' => 'DECIMAL',
                'constraint' => '18,2',
                'default' => 0,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('goods_receipt_id');
        $this->forge->addKey('purchase_order_item_id');
        $this->forge->addKey('product_id');

        $this->forge->addForeignKey(
            'goods_receipt_id',
            'goods_receipts',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'purchase_order_item_id',
            'purchase_order_items',
            'id',
            'RESTRICT',
            'RESTRICT'
        );

        $this->forge->addForeignKey(
            'product_id',
            'products',
            'id',
            'RESTRICT',
            'RESTRICT'
        );

        $this->forge->createTable('goods_receipt_items');
    }

    public function down()
    {
        $this->forge->dropTable('goods_receipt_items');
    }
}
