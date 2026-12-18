<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGoodsReceiptsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'receipt_number' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'purchase_order_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],
            'received_date' => [
                'type' => 'DATE',
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'received_by' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('receipt_number');
        $this->forge->addKey('purchase_order_id');

        $this->forge->addForeignKey(
            'purchase_order_id',
            'purchase_orders',
            'id',
            'RESTRICT',
            'RESTRICT'
        );

        $this->forge->createTable('goods_receipts');
    }

    public function down()
    {
        $this->forge->dropTable('goods_receipts');
    }
}
