<?php

namespace App\Controllers;

use App\Libraries\Tenant;

class Reports extends BaseController
{
    // ======================================
    // FILTER PERIODE
    // ======================================
    private function getPeriod(): array
    {
        $startDate = (string) (
            $this->request->getGet('start_date')
            ?: date('Y-m-01')
        );

        $endDate = (string) (
            $this->request->getGet('end_date')
            ?: date('Y-m-d')
        );

        foreach ([$startDate, $endDate] as $date) {
            $parsed = \DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $date
            );

            if (!$parsed || $parsed->format('Y-m-d') !== $date) {
                throw new \InvalidArgumentException(
                    'Format tanggal harus YYYY-MM-DD.'
                );
            }
        }

        if ($startDate > $endDate) {
            throw new \InvalidArgumentException(
                'Tanggal awal tidak boleh melebihi tanggal akhir.'
            );
        }

        return [$startDate, $endDate];
    }

    // ======================================
    // HALAMAN UTAMA REPORTS
    // ======================================
    public function index()
    {
        $db = \Config\Database::connect();
        $cid = Tenant::id();

        $productStats = $db->table('products')
            ->select("
                COUNT(*) AS total_products,
                COALESCE(SUM(current_stock), 0) AS total_stock,
                COALESCE(
                    SUM(current_stock * average_cost),
                    0
                ) AS inventory_value
            ", false)
            ->where('company_id', $cid)
            ->get()
            ->getRowArray();

        $purchaseStats = $db->table('purchase_orders')
            ->select("
                COUNT(*) AS total_purchases,
                COALESCE(SUM(total_amount), 0)
                    AS total_purchase_value
            ", false)
            ->where('company_id', $cid)
            ->where('status !=', 'cancelled')
            ->get()
            ->getRowArray();

        $salesStats = $db->table('sales')
            ->select("
                COUNT(*) AS total_sales,
                COALESCE(SUM(grand_total), 0)
                    AS total_sales_value,
                COALESCE(SUM(paid_amount), 0)
                    AS total_payments,
                COALESCE(
                    SUM(grand_total - paid_amount),
                    0
                ) AS total_receivables
            ", false)
            ->where('company_id', $cid)
            ->where('status', 'completed')
            ->get()
            ->getRowArray();

        return view('reports/index', [
            'title' => 'Reports Owner',
            'productStats' => $productStats,
            'purchaseStats' => $purchaseStats,
            'salesStats' => $salesStats,
        ]);
    }

    // ======================================
    // LAPORAN SALES
    // ======================================
    public function sales()
    {
        try {
            [$startDate, $endDate] = $this->getPeriod();
        } catch (\InvalidArgumentException $e) {
            return redirect()->to(site_url('reports'))
                ->with('error', $e->getMessage());
        }

        $db = \Config\Database::connect();
        $cid = Tenant::id();

        $sales = $db->table('sales s')
            ->select('
                s.id,
                s.invoice_number,
                s.sale_date,
                s.subtotal,
                s.discount,
                s.grand_total,
                s.paid_amount,
                s.payment_status,
                c.customer_name
            ')
            ->join('customers c', 'c.id = s.customer_id AND c.company_id = s.company_id')
            ->where('s.company_id', $cid)
            ->where('s.status', 'completed')
            ->where('s.sale_date >=', $startDate . ' 00:00:00')
            ->where('s.sale_date <=', $endDate . ' 23:59:59')
            ->orderBy('s.sale_date', 'DESC')
            ->get()
            ->getResultArray();

        $totalSales = 0;
        $totalPayments = 0;
        $totalReceivables = 0;

        foreach ($sales as $sale) {
            $totalSales += (float) $sale['grand_total'];
            $totalPayments += (float) $sale['paid_amount'];

            $totalReceivables += max(
                0,
                (float) $sale['grand_total']
                - (float) $sale['paid_amount']
            );
        }

        return view('reports/sales', [
            'title' => 'Laporan Penjualan',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'sales' => $sales,
            'totalTransactions' => count($sales),
            'totalSales' => $totalSales,
            'totalPayments' => $totalPayments,
            'totalReceivables' => $totalReceivables,
        ]);
    }

    // ======================================
    // LAPORAN PURCHASING
    // ======================================
    public function purchasing()
    {
        try {
            [$startDate, $endDate] = $this->getPeriod();
        } catch (\InvalidArgumentException $e) {
            return redirect()->to(site_url('reports'))
                ->with('error', $e->getMessage());
        }

        $db = \Config\Database::connect();
        $cid = Tenant::id();

        $purchases = $db->table('purchase_orders po')
            ->select('
                po.id,
                po.po_number,
                po.order_date,
                po.total_amount,
                po.status,
                s.supplier_name
            ')
            ->join('suppliers s', 's.id = po.supplier_id AND s.company_id = po.company_id')
            ->where('po.company_id', $cid)
            ->where('po.order_date >=', $startDate)
            ->where('po.order_date <=', $endDate)
            ->orderBy('po.order_date', 'DESC')
            ->get()
            ->getResultArray();

        $totalPurchaseValue = 0;

        foreach ($purchases as $purchase) {
            if ($purchase['status'] !== 'cancelled') {
                $totalPurchaseValue +=
                    (float) $purchase['total_amount'];
            }
        }

        return view('reports/purchasing', [
            'title' => 'Laporan Pembelian',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'purchases' => $purchases,
            'totalPurchases' => count($purchases),
            'totalPurchaseValue' => $totalPurchaseValue,
        ]);
    }

    // ======================================
    // LAPORAN INVENTORY
    // ======================================
    public function inventory()
    {
        try {
            [$startDate, $endDate] = $this->getPeriod();
        } catch (\InvalidArgumentException $e) {
            return redirect()->to(site_url('reports'))
                ->with('error', $e->getMessage());
        }

        $db = \Config\Database::connect();
        $cid = Tenant::id();

        $products = $db->table('products p')
            ->select('
                p.id,
                p.product_code,
                p.product_name,
                p.current_stock,
                p.average_cost,
                p.minimum_stock,
                u.unit_symbol
            ')
            ->join('units u', 'u.id = p.unit_id')
            ->where('p.company_id', $cid)
            ->orderBy('p.product_name', 'ASC')
            ->get()
            ->getResultArray();

        $movements = $db->table('stock_movements')
            ->select('
                product_id,
                quantity_in,
                quantity_out
            ')
            ->where('company_id', $cid)
            ->where('created_at >=', $startDate . ' 00:00:00')
            ->where('created_at <=', $endDate . ' 23:59:59')
            ->get()
            ->getResultArray();

        $periodTotals = [];

        foreach ($movements as $movement) {
            $productId = (int) $movement['product_id'];

            if (!isset($periodTotals[$productId])) {
                $periodTotals[$productId] = [
                    'in' => 0,
                    'out' => 0,
                ];
            }

            $periodTotals[$productId]['in'] +=
                (float) $movement['quantity_in'];

            $periodTotals[$productId]['out'] +=
                (float) $movement['quantity_out'];
        }

        $totalStock = 0;
        $totalValue = 0;
        $totalIn = 0;
        $totalOut = 0;

        foreach ($products as &$product) {
            $id = (int) $product['id'];

            $product['period_in'] =
                $periodTotals[$id]['in'] ?? 0;

            $product['period_out'] =
                $periodTotals[$id]['out'] ?? 0;

            $product['inventory_value'] =
                (float) $product['current_stock']
                * (float) $product['average_cost'];

            $totalStock += (float) $product['current_stock'];
            $totalValue += $product['inventory_value'];
            $totalIn += $product['period_in'];
            $totalOut += $product['period_out'];
        }

        unset($product);

        return view('reports/inventory', [
            'title' => 'Laporan Inventory',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'products' => $products,
            'totalProducts' => count($products),
            'totalStock' => $totalStock,
            'totalValue' => $totalValue,
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
        ]);
    }
}
