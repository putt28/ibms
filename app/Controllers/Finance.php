<?php

namespace App\Controllers;

use App\Libraries\Tenant;

class Finance extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $cid = Tenant::id();

        // =====================================
        // 1. STATISTIK PENJUALAN AKTIF
        // =====================================
        $salesStats = $db->table('sales')
            ->select("
                COUNT(*) AS total_transactions,
                COALESCE(SUM(grand_total), 0) AS total_sales,
                COALESCE(SUM(paid_amount), 0) AS total_paid,
                COALESCE(
                    SUM(grand_total - paid_amount),
                    0
                ) AS receivables
            ", false)
            ->where('company_id', $cid)
            ->where('status', 'completed')
            ->get()
            ->getRowArray();

        // =====================================
        // 2. TOTAL NILAI PURCHASE ORDER
        // =====================================
        $purchaseStats = $db->table('purchase_orders')
            ->select("
                COUNT(*) AS total_po,
                COALESCE(SUM(total_amount), 0)
                    AS purchase_value
            ", false)
            ->where('company_id', $cid)
            ->where('status !=', 'cancelled')
            ->get()
            ->getRowArray();

        // =====================================
        // 3. NILAI PERSEDIAAN
        // =====================================
        $inventoryStats = $db->table('products')
            ->select("
                COALESCE(
                    SUM(current_stock * average_cost),
                    0
                ) AS inventory_value
            ", false)
            ->where('company_id', $cid)
            ->get()
            ->getRowArray();

        // =====================================
        // 4. PENERIMAAN PEMBAYARAN
        // BERDASARKAN TABEL PAYMENTS
        // =====================================
        $paymentStats = $db->table('payments p')
            ->select("
                COUNT(*) AS payment_count,
                COALESCE(SUM(p.amount), 0)
                    AS total_received
            ", false)
            ->join('sales s', 's.id = p.sales_id AND s.company_id = p.company_id')
            ->where('p.company_id', $cid)
            ->where('s.status', 'completed')
            ->get()
            ->getRowArray();

        // =====================================
        // 5. RIWAYAT PEMBAYARAN TERBARU
        // =====================================
        $recentPayments = $db->table('payments p')
            ->select('
                p.id,
                p.payment_date,
                p.amount,
                p.payment_method,
                p.reference_number,
                s.id AS sales_id,
                s.invoice_number,
                c.customer_name
            ')
            ->join('sales s', 's.id = p.sales_id')
            ->join('customers c', 'c.id = s.customer_id AND c.company_id = s.company_id')
            ->where('p.company_id', $cid)
            ->where('s.status', 'completed')
            ->orderBy('p.id', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        // =====================================
        // 6. PIUTANG PER TRANSAKSI
        // =====================================
        $receivables = $db->table('sales s')
            ->select('
                s.id,
                s.invoice_number,
                s.sale_date,
                s.grand_total,
                s.paid_amount,
                s.payment_status,
                c.customer_name
            ')
            ->join('customers c', 'c.id = s.customer_id AND c.company_id = s.company_id')
            ->where('s.company_id', $cid)
            ->where('s.status', 'completed')
            ->where(
                's.grand_total > s.paid_amount',
                null,
                false
            )
            ->orderBy('s.sale_date', 'ASC')
            ->get()
            ->getResultArray();

        return view('finance/index', [
            'title' => 'Finance Management',

            'salesStats' => $salesStats,
            'purchaseStats' => $purchaseStats,
            'inventoryStats' => $inventoryStats,
            'paymentStats' => $paymentStats,

            'recentPayments' => $recentPayments,
            'receivables' => $receivables,
        ]);
    }
}
