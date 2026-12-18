<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePurchaseOrdersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'po_number' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'supplier_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],
            'order_date' => [
                'type' => 'DATE',
            ],
            'expected_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'total_amount' => [
                'type' => 'DECIMAL',
                'constraint' => '18,2',
                'default' => 0,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => [
                    'draft',
                    'ordered',
                    'partially_received',
                    'received',
                    'cancelled',
                ],
                'default' => 'draft',
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_by' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('po_number');
        $this->forge->addKey('supplier_id');
        $this->forge->addForeignKey(
            'supplier_id',
            'suppliers',
            'id',
            'RESTRICT',
            'RESTRICT'
        );

        $this->forge->createTable('purchase_orders');
    }

    public function down()
    {
        $this->forge->dropTable('purchase_orders');
    }
}
