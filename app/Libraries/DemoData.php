<?php

namespace App\Libraries;

use Config\Database;

/**
 * Pengaman data demo. Data demo SELALU milik satu perusahaan bernama
 * COMPANY_NAME; penghapusan hanya menyentuh baris dengan company_id perusahaan itu.
 */
final class DemoData
{
    public const COMPANY_NAME = 'PT Demo Sejahtera (DEMO)';

    public static function companyId(): ?int
    {
        $row = Database::connect()->table('companies')
            ->where('name', self::COMPANY_NAME)->get()->getRowArray();

        return $row ? (int) $row['id'] : null;
    }

    /** Urutan aman terhadap foreign key (anak dulu, induk kemudian). */
    private const TABLES = [
        'payments', 'sales_items', 'sales', 'stock_movements',
        'goods_receipt_items', 'goods_receipts', 'purchase_order_items', 'purchase_orders',
        'attendances', 'payrolls', 'employees', 'products',
        'categories', 'units', 'suppliers', 'customers', 'users',
    ];

    /**
     * Hapus seluruh data perusahaan demo. Menolak bila nama perusahaan bukan
     * COMPANY_NAME. Mengembalikan jumlah baris per tabel.
     */
    public static function remove(int $companyId): array
    {
        $db = Database::connect();
        $co = $db->table('companies')->where('id', $companyId)->get()->getRowArray();

        if (!$co || $co['name'] !== self::COMPANY_NAME) {
            throw new \RuntimeException('Bukan perusahaan demo; penghapusan dibatalkan.');
        }

        $counts = [];
        $db->transException(true)->transStart();

        try {
            foreach (self::TABLES as $t) {
                $db->table($t)->where('company_id', $companyId)->delete();
                $counts[$t] = $db->affectedRows();
            }
            // role_permissions ikut terhapus (ON DELETE CASCADE) bersama roles
            $db->table('roles')->where('company_id', $companyId)->delete();
            $counts['roles'] = $db->affectedRows();
            $db->table('companies')->where('id', $companyId)->where('name', self::COMPANY_NAME)->delete();
            $counts['companies'] = $db->affectedRows();
            $db->transComplete();
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        } finally {
            $db->transException(false);
        }

        return $counts;
    }
}
