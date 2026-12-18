<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInventoryTables extends Migration
{
    public function up()
    {
        // 1. TABEL CATEGORIES
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'category_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'description' => [
                'type' => 'TEXT',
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
        $this->forge->addUniqueKey('category_name');
        $this->forge->createTable('categories');

        // 2. TABEL UNITS
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'unit_name' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'unit_symbol' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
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
        $this->forge->addUniqueKey('unit_symbol');
        $this->forge->createTable('units');

        // 3. TABEL PRODUCTS
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'category_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],
            'unit_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],
            'product_code' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'product_name' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'purchase_price' => [
                'type' => 'DECIMAL',
                'constraint' => '18,2',
                'default' => 0,
            ],
            'selling_price' => [
                'type' => 'DECIMAL',
                'constraint' => '18,2',
                'default' => 0,
            ],
            'average_cost' => [
                'type' => 'DECIMAL',
                'constraint' => '18,2',
                'default' => 0,
            ],
            'current_stock' => [
                'type' => 'DECIMAL',
                'constraint' => '18,3',
                'default' => 0,
            ],
            'minimum_stock' => [
                'type' => 'DECIMAL',
                'constraint' => '18,3',
                'default' => 0,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default' => 'active',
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
        $this->forge->addUniqueKey('product_code');

        $this->forge->addForeignKey(
            'category_id',
            'categories',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'unit_id',
            'units',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->createTable('products');

        // 4. TABEL STOCK MOVEMENTS
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'product_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],
            'reference_type' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'reference_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'null' => true,
            ],
            'movement_type' => [
                'type' => 'ENUM',
                'constraint' => [
                    'initial',
                    'in',
                    'out',
                    'adjustment',
                    'reversal'
                ],
            ],
            'quantity_in' => [
                'type' => 'DECIMAL',
                'constraint' => '18,3',
                'default' => 0,
            ],
            'quantity_out' => [
                'type' => 'DECIMAL',
                'constraint' => '18,3',
                'default' => 0,
            ],
            'unit_cost' => [
                'type' => 'DECIMAL',
                'constraint' => '18,2',
                'default' => 0,
            ],
            'balance_qty' => [
                'type' => 'DECIMAL',
                'constraint' => '18,3',
                'default' => 0,
            ],
            'balance_value' => [
                'type' => 'DECIMAL',
                'constraint' => '18,2',
                'default' => 0,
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
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');

        $this->forge->addForeignKey(
            'product_id',
            'products',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'created_by',
            'users',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->createTable('stock_movements');
    }

    public function down()
    {
        $this->forge->dropTable('stock_movements');
        $this->forge->dropTable('products');
        $this->forge->dropTable('units');
        $this->forge->dropTable('categories');
    }
}
