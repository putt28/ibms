<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tenant isolation for IBMS.
 *
 * Existing records are retained and assigned to the existing/legacy company.
 * Newly registered companies start with no operational records.
 */
class AddCompanyTenantIsolation extends Migration
{
    private array $tenantTables = [
        'users',
        'categories',
        'units',
        'products',
        'stock_movements',
        'suppliers',
        'purchase_orders',
        'purchase_order_items',
        'goods_receipts',
        'goods_receipt_items',
        'customers',
        'sales',
        'sales_items',
        'payments',
        'employees',
        'attendances',
        'payrolls',
    ];

    public function up()
    {
        if (!$this->db->tableExists('companies')) {
            $this->forge->addField([
                'id' => [
                    'type' => 'BIGINT',
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'name' => [
                    'type' => 'VARCHAR',
                    'constraint' => 150,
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
            $this->forge->createTable('companies');
        }

        if ($this->db->tableExists('companies')
            && !$this->hasColumn('companies', 'updated_at')) {
            $this->forge->addColumn('companies', [
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
        }

        foreach ($this->tenantTables as $table) {
            if (!$this->db->tableExists($table)) {
                continue;
            }

            if (!$this->hasColumn($table, 'company_id')) {
                $this->forge->addColumn($table, [
                    'company_id' => [
                        'type' => 'BIGINT',
                        'unsigned' => true,
                        'null' => true,
                    ],
                ]);
            }

            $indexName = 'idx_' . $table . '_company';
            $indexes = $this->db->query(
                'SHOW INDEX FROM `' . $table . '`'
            )->getResultArray();

            $hasIndex = false;
            foreach ($indexes as $index) {
                if ($index['Key_name'] === $indexName) {
                    $hasIndex = true;
                    break;
                }
            }

            if (!$hasIndex) {
                $this->db->query(
                    'ALTER TABLE `' . $table . '` ADD INDEX `'
                    . $indexName . '` (`company_id`)'
                );
            }
        }

        // SAFE BACKFILL (rewritten 2026-12-17).
        //
        // The previous version of this migration mapped every NULL row to
        // "the first company that has a user". On installations where a NEW
        // company had already registered, that handed ALL legacy data to
        // the new company. The rules now are:
        //   * rows that already carry a company_id are NEVER touched;
        //   * rows with NULL company_id belong to the legacy installation and
        //     are assigned to a dedicated legacy company ("Perusahaan Lama"),
        //     which is created only when such rows exist;
        //   * child rows inherit company_id from their parent first, so a
        //     child of an already-tagged parent is never re-assigned.

        // 1) Children inherit from parents that already have a company.
        $this->inheritCompany('stock_movements', 'products', 'product_id');
        $this->inheritCompany('purchase_order_items', 'purchase_orders', 'purchase_order_id');
        $this->inheritCompany('goods_receipts', 'purchase_orders', 'purchase_order_id');
        $this->inheritCompany('goods_receipt_items', 'goods_receipts', 'goods_receipt_id');
        $this->inheritCompany('sales_items', 'sales', 'sales_id');
        $this->inheritCompany('payments', 'sales', 'sales_id');
        $this->inheritCompany('attendances', 'employees', 'employee_id');
        $this->inheritCompany('payrolls', 'employees', 'employee_id');

        // 2) Whatever is still NULL is legacy data.
        $legacyCompanyId = null;
        if ($this->hasNullTenantRows()) {
            $legacyCompanyId = $this->ensureLegacyCompany();

            foreach ([
                'users', 'categories', 'units', 'products',
                'stock_movements', 'suppliers', 'purchase_orders',
                'customers', 'sales', 'employees',
                'purchase_order_items', 'goods_receipts',
                'goods_receipt_items', 'sales_items', 'payments',
                'attendances', 'payrolls',
            ] as $table) {
                $this->fillNullCompany($table, $legacyCompanyId);
            }
        }

        // Replace globally unique business codes with tenant-scoped unique keys.
        foreach ([
            'categories' => 'category_name',
            'units' => 'unit_symbol',
            'products' => 'product_code',
            'suppliers' => 'supplier_code',
            'purchase_orders' => 'po_number',
            'goods_receipts' => 'receipt_number',
            'customers' => 'customer_code',
            'sales' => 'invoice_number',
            'employees' => 'employee_code',
        ] as $table => $column) {
            $this->makeUniquePerCompany($table, $column);
        }
    }

    /** Live check: the connection caches field lists within one run. */
    private function hasColumn(string $table, string $column): bool
    {
        return (bool) $this->db->query(
            'SELECT 1 FROM information_schema.COLUMNS
              WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            [$table, $column]
        )->getRowArray();
    }

    private function hasNullTenantRows(): bool
    {
        foreach ($this->tenantTables as $table) {
            if (!$this->db->tableExists($table)
                || !$this->hasColumn($table, 'company_id')) {
                continue;
            }
            $n = $this->db->table($table)
                ->where('company_id IS NULL', null, false)
                ->countAllResults();
            if ($n > 0) {
                return true;
            }
        }
        return false;
    }

    private function ensureLegacyCompany(): int
    {
        $existing = $this->db->table('companies')
            ->where('name', 'Perusahaan Lama')
            ->get(1)
            ->getRowArray();

        if ($existing) {
            return (int) $existing['id'];
        }

        $this->db->table('companies')->insert([
            'name' => 'Perusahaan Lama',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->insertID();
    }

    private function fillNullCompany(string $table, int $companyId): void
    {
        if (!$this->db->tableExists($table)
            || !$this->hasColumn($table, 'company_id')) {
            return;
        }

        $this->db->table($table)
            ->where('company_id IS NULL', null, false)
            ->update(['company_id' => $companyId]);
    }

    private function inheritCompany(
        string $child,
        string $parent,
        string $foreignKey
    ): void {
        if (!$this->db->tableExists($child)
            || !$this->db->tableExists($parent)
            || !$this->hasColumn($child, 'company_id')
            || !$this->hasColumn($parent, 'company_id')
            || !$this->hasColumn($child, $foreignKey)) {
            return;
        }

        $this->db->query(
            'UPDATE `' . $child . '` child
             INNER JOIN `' . $parent . '` parent
                ON parent.id = child.`' . $foreignKey . '`
             SET child.company_id = parent.company_id
             WHERE child.company_id IS NULL AND parent.company_id IS NOT NULL'
        );
    }

    private function makeUniquePerCompany(
        string $table,
        string $column
    ): void {
        if (!$this->db->tableExists($table)
            || !$this->hasColumn($table, $column)
            || !$this->hasColumn($table, 'company_id')) {
            return;
        }

        $indexes = $this->db->query(
            'SHOW INDEX FROM `' . $table . '`'
        )->getResultArray();

        $grouped = [];
        foreach ($indexes as $index) {
            $name = $index['Key_name'];
            if ($name === 'PRIMARY') {
                continue;
            }
            $grouped[$name]['non_unique'] = (int) $index['Non_unique'];
            $grouped[$name]['columns'][(int) $index['Seq_in_index']] =
                $index['Column_name'];
        }

        foreach ($grouped as $name => $info) {
            $columns = array_values($info['columns'] ?? []);
            if (
                $info['non_unique'] === 0
                && $columns === [$column]
            ) {
                $this->db->query(
                    'ALTER TABLE `' . $table . '` DROP INDEX `' . $name . '`'
                );
            }
        }

        $indexes = $this->db->query(
            'SHOW INDEX FROM `' . $table . '`'
        )->getResultArray();

        $hasComposite = false;
        $compositeName = 'uq_' . $table . '_company_' . $column;
        foreach ($indexes as $index) {
            if ($index['Key_name'] === $compositeName) {
                $hasComposite = true;
                break;
            }
        }

        if (!$hasComposite) {
            $this->db->query(
                'ALTER TABLE `' . $table . '` ADD UNIQUE INDEX `'
                . $compositeName . '` (`company_id`, `' . $column . '`)'
            );
        }
    }

    public function down()
    {
        // Intentionally non-destructive: dropping tenant columns could
        // expose or destroy company ownership information.
    }
}
