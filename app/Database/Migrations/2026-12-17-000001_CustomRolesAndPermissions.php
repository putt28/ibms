<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Owner + Custom Role system, and hardening of tenant integrity.
 *
 *  - roles become company-scoped (roles.company_id) and get is_owner.
 *  - role_permissions (view/create/edit/delete/export per module).
 *  - Each company receives its own immutable "Owner" role.
 *  - Legacy global roles (Admin Gudang, Admin Keuangan, Admin HRD, Karyawan)
 *    are CLONED into every company that has users using them, with the same
 *    effective access they had before, so no existing account loses access.
 *    The company Owner may later edit or delete those clones - they are
 *    ordinary custom roles from now on.
 *  - company_id columns get uniform types, foreign keys and NOT NULL
 *    (only when no NULL rows remain).
 *  - Dangerous cascading foreign keys are replaced (deleting a role or a
 *    category must never delete users / products / stock history).
 *
 * Nothing is truncated or deleted. down() is intentionally non-destructive.
 */
class CustomRolesAndPermissions extends Migration
{
    /** Tables that carry company_id (children included). */
    private array $tenantTables = [
        'users', 'categories', 'units', 'products', 'stock_movements',
        'suppliers', 'purchase_orders', 'purchase_order_items',
        'goods_receipts', 'goods_receipt_items', 'customers', 'sales',
        'sales_items', 'payments', 'employees', 'attendances', 'payrolls',
    ];

    /**
     * Effective access of the old fixed roles, expressed in the new
     * module/action model. [module => 'vcedx'] (v=view c=create e=edit
     * d=delete x=export).
     */
    private array $legacyMatrix = [
        'Admin Gudang' => [
            'dashboard' => 'v', 'inventory' => 'vcedx', 'categories' => 'vced',
            'units' => 'vced', 'suppliers' => 'vced', 'purchasing' => 'vce',
            'sales' => 'vced', 'customers' => 'vced',
        ],
        'Admin Keuangan' => [
            'dashboard' => 'v', 'finance' => 'v', 'reports' => 'vx',
        ],
        'Admin HRD' => [
            'dashboard' => 'v', 'employees' => 'vced', 'attendance' => 'vced',
            'payroll' => 'vcedx',
        ],
        'Karyawan' => [
            'dashboard' => 'v', 'my_attendance' => 'vc', 'payslip' => 'v',
        ],
    ];

    /** Modules + supported actions (mirror of App\Libraries\Permission). */
    private array $allModules = [
        'dashboard' => 'v', 'inventory' => 'vcedx', 'categories' => 'vced',
        'units' => 'vced', 'suppliers' => 'vced', 'purchasing' => 'vce',
        'customers' => 'vced', 'sales' => 'vced', 'finance' => 'v',
        'reports' => 'vx', 'employees' => 'vced', 'attendance' => 'vced',
        'my_attendance' => 'vc', 'payroll' => 'vcedx', 'payslip' => 'v',
        'users' => 'vced', 'roles' => 'vced',
    ];

    public function up()
    {
        $this->prepareRolesTable();
        $this->createRolePermissionsTable();
        $this->normalizeCompanyColumns();
        $this->migrateRolesPerCompany();
        $this->hardenForeignKeys();
        $this->enforceNotNullCompany();
    }

    // ------------------------------------------------------------------
    // roles + role_permissions
    // ------------------------------------------------------------------

    private function prepareRolesTable(): void
    {
        if (!$this->hasColumn('roles', 'company_id')) {
            $this->forge->addColumn('roles', [
                'company_id' => [
                    'type' => 'BIGINT', 'unsigned' => true, 'null' => true,
                    'after' => 'id',
                ],
            ]);
        }
        if (!$this->hasColumn('roles', 'is_owner')) {
            $this->forge->addColumn('roles', [
                'is_owner' => [
                    'type' => 'TINYINT', 'constraint' => 1,
                    'unsigned' => true, 'default' => 0,
                ],
            ]);
        }

        // role_name used to be globally UNIQUE -> unique per company.
        foreach ($this->indexesOf('roles') as $name => $info) {
            if ($info['unique'] && $info['cols'] === ['role_name']) {
                $this->db->query('ALTER TABLE `roles` DROP INDEX `' . $name . '`');
            }
        }
        $this->addIndexIfMissing(
            'roles', 'uq_roles_company_name',
            'UNIQUE INDEX', '(`company_id`, `role_name`)'
        );
        $this->addIndexIfMissing('roles', 'idx_roles_company', 'INDEX', '(`company_id`)');
    }

    private function createRolePermissionsTable(): void
    {
        if ($this->db->tableExists('role_permissions')) {
            return;
        }
        $this->db->query(
            'CREATE TABLE `role_permissions` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `role_id` BIGINT UNSIGNED NOT NULL,
                `module` VARCHAR(40) NOT NULL,
                `can_view` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
                `can_create` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
                `can_edit` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
                `can_delete` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
                `can_export` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_role_module` (`role_id`, `module`),
                CONSTRAINT `fk_role_permissions_role` FOREIGN KEY (`role_id`)
                    REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci'
        );
    }

    private function normalizeCompanyColumns(): void
    {
        // payments / stock_movements were created with INT(10) company_id.
        foreach ($this->tenantTables as $table) {
            if (!$this->db->tableExists($table)) {
                continue;
            }
            if (!$this->hasColumn($table, 'company_id')) {
                $this->forge->addColumn($table, [
                    'company_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
                ]);
            }
            $this->db->query(
                'ALTER TABLE `' . $table . '` MODIFY `company_id` BIGINT UNSIGNED NULL'
            );
            $this->addIndexIfMissing(
                $table, 'idx_' . $table . '_company', 'INDEX', '(`company_id`)'
            );
        }
        $this->db->query(
            'ALTER TABLE `roles` MODIFY `company_id` BIGINT UNSIGNED NULL'
        );
    }

    /**
     * For every company: create its Owner role, and clone every legacy
     * global role that its users use.
     */
    private function migrateRolesPerCompany(): void
    {
        $now = date('Y-m-d H:i:s');

        $globalOwner = $this->db->table('roles')
            ->where('company_id IS NULL', null, false)
            ->where('LOWER(role_name)', 'owner')
            ->get(1)->getRowArray();

        $companies = $this->db->table('companies')->get()->getResultArray();

        foreach ($companies as $company) {
            $companyId = (int) $company['id'];

            // ---- Owner role of this company
            $ownerRole = $this->db->table('roles')
                ->where('company_id', $companyId)
                ->where('is_owner', 1)
                ->get(1)->getRowArray();

            if (!$ownerRole) {
                $this->db->table('roles')->insert([
                    'company_id'  => $companyId,
                    'role_name'   => 'Owner',
                    'description' => 'Pemilik perusahaan - akses penuh ke seluruh modul',
                    'is_owner'    => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
                $ownerRoleId = (int) $this->db->insertID();
            } else {
                $ownerRoleId = (int) $ownerRole['id'];
            }
            $this->grantAll($ownerRoleId);

            if ($globalOwner) {
                $this->db->table('users')
                    ->where('company_id', $companyId)
                    ->where('role_id', (int) $globalOwner['id'])
                    ->update(['role_id' => $ownerRoleId]);
            }

            // ---- Clone the other legacy global roles used by this company
            $used = $this->db->query(
                'SELECT DISTINCT r.id, r.role_name, r.description
                   FROM users u JOIN roles r ON r.id = u.role_id
                  WHERE u.company_id = ? AND r.company_id IS NULL',
                [$companyId]
            )->getResultArray();

            foreach ($used as $global) {
                $clone = $this->db->table('roles')
                    ->where('company_id', $companyId)
                    ->where('role_name', $global['role_name'])
                    ->get(1)->getRowArray();

                if (!$clone) {
                    $this->db->table('roles')->insert([
                        'company_id'  => $companyId,
                        'role_name'   => $global['role_name'],
                        'description' => $global['description'],
                        'is_owner'    => 0,
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ]);
                    $cloneId = (int) $this->db->insertID();
                    $this->seedLegacyPermissions($cloneId, $global['role_name']);
                } else {
                    $cloneId = (int) $clone['id'];
                }

                $this->db->table('users')
                    ->where('company_id', $companyId)
                    ->where('role_id', (int) $global['id'])
                    ->update(['role_id' => $cloneId]);
            }
        }
    }

    private function grantAll(int $roleId): void
    {
        foreach ($this->allModules as $module => $actions) {
            $this->upsertPermission($roleId, $module, $actions);
        }
    }

    private function seedLegacyPermissions(int $roleId, string $roleName): void
    {
        foreach ($this->legacyMatrix[$roleName] ?? [] as $module => $actions) {
            $this->upsertPermission($roleId, $module, $actions);
        }
    }

    private function upsertPermission(int $roleId, string $module, string $actions): void
    {
        $exists = $this->db->table('role_permissions')
            ->where('role_id', $roleId)->where('module', $module)
            ->countAllResults();
        if ($exists) {
            return;
        }
        $this->db->table('role_permissions')->insert([
            'role_id'    => $roleId,
            'module'     => $module,
            'can_view'   => str_contains($actions, 'v') ? 1 : 0,
            'can_create' => str_contains($actions, 'c') ? 1 : 0,
            'can_edit'   => str_contains($actions, 'e') ? 1 : 0,
            'can_delete' => str_contains($actions, 'd') ? 1 : 0,
            'can_export' => str_contains($actions, 'x') ? 1 : 0,
        ]);
    }

    // ------------------------------------------------------------------
    // Foreign keys / integrity
    // ------------------------------------------------------------------

    private function hardenForeignKeys(): void
    {
        // users.role_id used ON DELETE CASCADE: deleting a role deleted its users!
        $this->replaceFk(
            'users', 'users_role_id_foreign',
            'FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE'
        );
        // stock_movements.created_by CASCADE: deleting a user wiped stock history.
        $this->replaceFk(
            'stock_movements', 'stock_movements_created_by_foreign',
            'FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE'
        );
        // deleting a category / unit wiped the products using it.
        $this->replaceFk(
            'products', 'products_category_id_foreign',
            'FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE'
        );
        $this->replaceFk(
            'products', 'products_unit_id_foreign',
            'FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE'
        );

        // company_id -> companies(id) for every tenant table + roles.
        foreach (array_merge($this->tenantTables, ['roles']) as $table) {
            if (!$this->db->tableExists($table)) {
                continue;
            }
            $this->replaceFk(
                $table, 'fk_' . $table . '_company',
                'FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE'
            );
        }
    }

    private function enforceNotNullCompany(): void
    {
        foreach ($this->tenantTables as $table) {
            if (!$this->db->tableExists($table)) {
                continue;
            }
            $nulls = $this->db->table($table)
                ->where('company_id IS NULL', null, false)
                ->countAllResults();
            if ($nulls === 0) {
                $this->db->query(
                    'ALTER TABLE `' . $table . '` MODIFY `company_id` BIGINT UNSIGNED NOT NULL'
                );
            } else {
                log_message(
                    'warning',
                    "Migration: {$table} still has {$nulls} rows with NULL company_id; NOT NULL skipped."
                );
            }
        }
    }

    // ------------------------------------------------------------------
    // helpers
    // ------------------------------------------------------------------

    /** Live check (the connection caches field lists across migrations). */
    private function hasColumn(string $table, string $column): bool
    {
        return (bool) $this->db->query(
            'SELECT 1 FROM information_schema.COLUMNS
              WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            [$table, $column]
        )->getRowArray();
    }

    private function indexesOf(string $table): array
    {
        $out = [];
        foreach ($this->db->query('SHOW INDEX FROM `' . $table . '`')->getResultArray() as $r) {
            if ($r['Key_name'] === 'PRIMARY') {
                continue;
            }
            $out[$r['Key_name']]['unique'] = ((int) $r['Non_unique']) === 0;
            $out[$r['Key_name']]['cols'][(int) $r['Seq_in_index']] = $r['Column_name'];
        }
        foreach ($out as $k => $v) {
            ksort($v['cols']);
            $out[$k]['cols'] = array_values($v['cols']);
        }
        return $out;
    }

    private function addIndexIfMissing(string $table, string $name, string $type, string $cols): void
    {
        if (!isset($this->indexesOf($table)[$name])) {
            $this->db->query("ALTER TABLE `{$table}` ADD {$type} `{$name}` {$cols}");
        }
    }

    private function replaceFk(string $table, string $name, string $definition): void
    {
        if (!$this->db->tableExists($table)) {
            return;
        }
        $exists = $this->db->query(
            'SELECT 1 FROM information_schema.TABLE_CONSTRAINTS
              WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ?
                AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = \'FOREIGN KEY\'',
            [$table, $name]
        )->getRowArray();
        if ($exists) {
            $this->db->query("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$name}`");
        }
        $this->db->query("ALTER TABLE `{$table}` ADD CONSTRAINT `{$name}` {$definition}");
    }

    public function down()
    {
        // Intentionally non-destructive: dropping role/permission data or
        // tenant ownership could lock users out or expose data.
    }
}
