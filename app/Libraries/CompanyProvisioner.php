<?php

namespace App\Libraries;

use Config\Database;

/**
 * Creates a complete, EMPTY company workspace in one database transaction:
 *   company  ->  Owner role (+ full permissions)  ->  Owner user
 *            ->  default master data (categories & units only).
 * No operational record (products, customers, suppliers, transactions,
 * employees ...) is ever copied from another company.
 */
final class CompanyProvisioner
{
    /** Master data every new company starts with (editable by the Owner). */
    public const DEFAULT_CATEGORIES = [
        ['Elektronik', 'Kategori Elektronik'],
        ['Peralatan Kantor', 'Kategori Peralatan Kantor'],
        ['Perlengkapan Rumah Tangga', 'Kategori Perlengkapan Rumah Tangga'],
        ['Makanan dan Minuman', 'Kategori Makanan dan Minuman'],
        ['Lainnya', 'Kategori Lainnya'],
    ];

    public const DEFAULT_UNITS = [
        ['Pieces', 'pcs'], ['Kilogram', 'kg'], ['Liter', 'ltr'],
        ['Box', 'box'], ['Meter', 'm'], ['Dus', 'dus'],
    ];

    /**
     * @param array{company_name:string,owner_name:string,username:string,email:?string,password:string} $in
     * @return array{company_id:int,owner_user_id:int,owner_role_id:int}
     * @throws \Throwable the transaction is rolled back before rethrowing
     */
    public static function create(array $in): array
    {
        $db  = Database::connect();
        $now = date('Y-m-d H:i:s');

        $db->transException(true)->transStart();

        try {
            $db->table('companies')->insert([
                'name'       => trim($in['company_name']),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $companyId = (int) $db->insertID();

            $db->table('roles')->insert([
                'company_id'  => $companyId,
                'role_name'   => 'Owner',
                'description' => 'Pemilik perusahaan - akses penuh ke seluruh modul',
                'is_owner'    => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
            $roleId = (int) $db->insertID();

            // Owner is also given explicit rows so the role editor / reports
            // show a full matrix (the engine itself treats is_owner as all-access).
            foreach (Permission::MODULES as $module => $def) {
                $row = ['role_id' => $roleId, 'module' => $module];
                foreach (Permission::ACTIONS as $a) {
                    $row['can_' . $a] = in_array($a, $def['actions'], true) ? 1 : 0;
                }
                $db->table('role_permissions')->insert($row);
            }

            $db->table('users')->insert([
                'company_id'    => $companyId,
                'role_id'       => $roleId,
                'full_name'     => trim($in['owner_name']),
                'username'      => trim($in['username']),
                'email'         => $in['email'] !== null ? strtolower(trim($in['email'])) : null,
                'password_hash' => password_hash($in['password'], PASSWORD_DEFAULT),
                'status'        => 'active',
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
            $userId = (int) $db->insertID();

            foreach (self::DEFAULT_CATEGORIES as [$name, $desc]) {
                $db->table('categories')->insert([
                    'company_id'    => $companyId,
                    'category_name' => $name,
                    'description'   => $desc,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
            foreach (self::DEFAULT_UNITS as [$name, $symbol]) {
                $db->table('units')->insert([
                    'company_id'  => $companyId,
                    'unit_name'   => $name,
                    'unit_symbol' => $symbol,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }

            $db->transComplete();
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        } finally {
            $db->transException(false);
        }

        return [
            'company_id'    => $companyId,
            'owner_user_id' => $userId,
            'owner_role_id' => $roleId,
        ];
    }
}
