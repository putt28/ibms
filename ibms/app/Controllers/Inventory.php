<?php

namespace App\Controllers;

use App\Libraries\Tenant;

class Inventory extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $companyId = Tenant::id();

        // =====================================
        // DAFTAR PRODUK PER PERUSAHAAN
        // =====================================
        $products = $db->table('products p')
            ->select('p.*, c.category_name, u.unit_symbol')
            ->join('categories c', 'c.id = p.category_id')
            ->join('units u', 'u.id = p.unit_id')
            ->where('p.company_id', $companyId)
            ->orderBy('p.id', 'DESC')
            ->get()
            ->getResultArray();

        // =====================================
        // STATISTIK INVENTORY PER PERUSAHAAN
        // =====================================
        $stats = $db->table('products')
            ->select("
                COUNT(*) AS total_products,
                COALESCE(SUM(current_stock), 0) AS total_stock,
                COALESCE(
                    SUM(current_stock * average_cost), 0
                ) AS inventory_value,
                COALESCE(
                    SUM(
                        CASE
                            WHEN current_stock <= minimum_stock
                            THEN 1 ELSE 0
                        END
                    ), 0
                ) AS low_stock
            ", false)
            ->where('company_id', $companyId)
            ->get()
            ->getRowArray();

        $data = [
            'title' => 'Inventory Management',
            'products' => $products,
            'totalProducts' => (int) ($stats['total_products'] ?? 0),
            'totalStock' => (float) ($stats['total_stock'] ?? 0),
            'inventoryValue' => (float) ($stats['inventory_value'] ?? 0),
            'lowStock' => (int) ($stats['low_stock'] ?? 0),
        ];

        return view('inventory/index', $data);
    }

    public function stockReport()
    {
        $db = \Config\Database::connect();
        $companyId = Tenant::id();

        // =====================================
        // FILTER TANGGAL
        // =====================================
        $startDate = $this->request->getGet('start_date')
            ?: date('Y-m-01');

        $endDate = $this->request->getGet('end_date')
            ?: date('Y-m-d');

        $validStart = \DateTime::createFromFormat(
            '!Y-m-d',
            $startDate
        );

        $validEnd = \DateTime::createFromFormat(
            '!Y-m-d',
            $endDate
        );

        if (
            !$validStart ||
            !$validEnd ||
            $validStart->format('Y-m-d') !== $startDate ||
            $validEnd->format('Y-m-d') !== $endDate ||
            $startDate > $endDate
        ) {
            return redirect()->back()
                ->with(
                    'error',
                    'Rentang tanggal laporan tidak valid.'
                );
        }

        // =====================================
        // PRODUK PERUSAHAAN
        // =====================================
        $products = $db->table('products p')
            ->select('p.*, c.category_name, u.unit_symbol')
            ->join('categories c', 'c.id = p.category_id')
            ->join('units u', 'u.id = p.unit_id')
            ->where('p.company_id', $companyId)
            ->orderBy('p.product_name', 'ASC')
            ->get()
            ->getResultArray();

        // =====================================
        // MUTASI STOK PERUSAHAAN
        // =====================================
        $movements = $db->table('stock_movements sm')
            ->select('sm.*, p.product_code, p.product_name')
            ->join(
                'products p',
                'p.id = sm.product_id'
            )
            ->where('p.company_id', $companyId)
            ->where(
                'sm.created_at >=',
                $startDate . ' 00:00:00'
            )
            ->where(
                'sm.created_at <=',
                $endDate . ' 23:59:59'
            )
            ->orderBy('sm.created_at', 'DESC')
            ->orderBy('sm.id', 'DESC')
            ->get()
            ->getResultArray();

        // =====================================
        // HITUNG STOK MASUK DAN KELUAR
        // =====================================
        $totals = [];

        $totalIn = 0;
        $totalOut = 0;
        $totalInventoryValue = 0;

        foreach ($products as $product) {
            $id = $product['id'];

            $totals[$id] = [
                'quantity_in' => 0,
                'quantity_out' => 0,
            ];

            $totalInventoryValue +=
                (float) $product['current_stock'] *
                (float) $product['average_cost'];
        }

        foreach ($movements as $movement) {
            $id = $movement['product_id'];

            if (!isset($totals[$id])) {
                continue;
            }

            $in = (float) $movement['quantity_in'];
            $out = (float) $movement['quantity_out'];

            $totals[$id]['quantity_in'] += $in;
            $totals[$id]['quantity_out'] += $out;

            $totalIn += $in;
            $totalOut += $out;
        }

        // =====================================
        // GABUNGKAN DATA LAPORAN PRODUK
        // =====================================
        foreach ($products as &$product) {
            $id = $product['id'];

            $product['period_in'] =
                $totals[$id]['quantity_in'];

            $product['period_out'] =
                $totals[$id]['quantity_out'];

            $product['inventory_value'] =
                (float) $product['current_stock'] *
                (float) $product['average_cost'];
        }

        unset($product);

        return view('inventory/stock_report', [
            'title' => 'Laporan Persediaan',
            'products' => $products,
            'movements' => $movements,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalProducts' => count($products),
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
            'totalInventoryValue' => $totalInventoryValue,
        ]);
    }

    // =====================================
    // EXPORT STOK (per perusahaan)
    // =====================================
    private function exportRows(): array
    {
        return \Config\Database::connect()->table('products p')
            ->select('p.product_code, p.product_name, c.category_name, u.unit_symbol, p.current_stock, p.minimum_stock, p.average_cost, p.selling_price')
            ->join('categories c', 'c.id = p.category_id AND c.company_id = p.company_id')
            ->join('units u', 'u.id = p.unit_id AND u.company_id = p.company_id')
            ->where('p.company_id', Tenant::id())
            ->orderBy('p.product_name', 'ASC')
            ->get()->getResultArray();
    }

    public function exportExcel()
    {
        $sheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $ws = $sheet->getActiveSheet();
        $ws->setTitle('Stok');
        $ws->fromArray(['Kode', 'Produk', 'Kategori', 'Satuan', 'Stok', 'Stok Minimum', 'Harga Pokok Rata-rata', 'Harga Jual', 'Nilai Persediaan'], null, 'A1');
        $r = 2;
        foreach ($this->exportRows() as $row) {
            $ws->fromArray([$row['product_code'], $row['product_name'], $row['category_name'], $row['unit_symbol'],
                (float) $row['current_stock'], (float) $row['minimum_stock'], (float) $row['average_cost'],
                (float) $row['selling_price'], (float) $row['current_stock'] * (float) $row['average_cost']], null, 'A' . $r++);
        }
        foreach (range('A', 'I') as $col) {
            $ws->getColumnDimension($col)->setAutoSize(true);
        }
        $ws->getStyle('A1:I1')->getFont()->setBold(true);

        ob_start();
        (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($sheet))->save('php://output');
        $bin = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan-stok-' . date('Ymd') . '.xlsx"')
            ->setBody($bin);
    }

    public function exportPdf()
    {
        $html = '<h3>Laporan Persediaan - ' . esc((string) session()->get('company_name')) . '</h3><p>' . date('d/m/Y H:i') . '</p>'
            . '<table width="100%" border="1" cellspacing="0" cellpadding="4" style="font-size:11px"><tr style="background:#eee"><th>Kode</th><th>Produk</th><th>Kategori</th><th>Stok</th><th>Min</th><th>HPP</th><th>Nilai</th></tr>';
        foreach ($this->exportRows() as $row) {
            $html .= '<tr><td>' . esc($row['product_code']) . '</td><td>' . esc($row['product_name']) . '</td><td>' . esc($row['category_name'])
                . '</td><td align="right">' . (float) $row['current_stock'] . ' ' . esc($row['unit_symbol']) . '</td><td align="right">' . (float) $row['minimum_stock']
                . '</td><td align="right">' . number_format((float) $row['average_cost'], 0, ',', '.') . '</td><td align="right">'
                . number_format((float) $row['current_stock'] * (float) $row['average_cost'], 0, ',', '.') . '</td></tr>';
        }
        $html .= '</table>';
        $pdf = new \Dompdf\Dompdf();
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'landscape');
        $pdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan-stok-' . date('Ymd') . '.pdf"')
            ->setBody($pdf->output());
    }
}
