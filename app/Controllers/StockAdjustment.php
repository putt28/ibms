<?php

namespace App\Controllers;

use App\Libraries\Tenant;

class StockAdjustment extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $movements = $db->table('stock_movements sm')
            ->select('sm.*, p.product_code, p.product_name, u.unit_symbol')
            ->join('products p', 'p.id = sm.product_id')
            ->join('units u', 'u.id = p.unit_id')
            ->where('sm.company_id', Tenant::id())
            ->where('p.company_id', Tenant::id())
            ->where('sm.movement_type', 'adjustment')
            ->orderBy('sm.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('inventory/stock_adjustments/index', [
            'title' => 'Penyesuaian Stok',
            'movements' => $movements,
        ]);
    }

    public function createForm()
    {
        $db = \Config\Database::connect();

        $products = $db->table('products p')
            ->select('p.id, p.product_code, p.product_name, p.current_stock, u.unit_symbol')
            ->join('units u', 'u.id = p.unit_id')
            ->where('p.company_id', Tenant::id())
            ->where('p.status', 'active')
            ->orderBy('p.product_name', 'ASC')
            ->get()
            ->getResultArray();

        return view('inventory/stock_adjustments/create', [
            'title' => 'Tambah Penyesuaian Stok',
            'products' => $products,
        ]);
    }

    public function store()
    {
        $rules = [
            'product_id' => 'required|is_natural_no_zero',
            'physical_stock' => 'required|decimal|greater_than_equal_to[0]',
            'notes' => 'required|min_length[3]|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $productId = (int) $this->request->getPost('product_id');
        $physicalStock = (float) $this->request->getPost('physical_stock');
        $notes = trim($this->request->getPost('notes'));

        $db = \Config\Database::connect();

        $db->transBegin();

        try {

            // Ambil dan kunci data produk.
            $product = $db->query(
                "SELECT * FROM products
                 WHERE id = ? AND company_id = ? AND status = 'active'
                 FOR UPDATE",
                [$productId, Tenant::id()]
            )->getRowArray();

            if (!$product) {
                throw new \RuntimeException(
                    'Produk tidak ditemukan atau tidak aktif.'
                );
            }

            $systemStock = (float) $product['current_stock'];
            $averageCost = (float) $product['average_cost'];

            // Hitung selisih stok.
            $difference = round(
                $physicalStock - $systemStock,
                3
            );

            if (abs($difference) < 0.0005) {
                throw new \RuntimeException(
                    'Stok fisik sama dengan stok sistem. Tidak perlu penyesuaian.'
                );
            }

            // Tentukan jumlah stok masuk dan keluar.
            $quantityIn = $difference > 0 ? $difference : 0;
            $quantityOut = $difference < 0 ? abs($difference) : 0;

            // Hitung nilai persediaan berdasarkan Average Cost.
            $balanceValue = round(
                $physicalStock * $averageCost,
                2
            );

            // Update stok produk.
            $updated = $db->table('products')
                ->where('id', $productId)
                ->where('company_id', Tenant::id())
                ->update([
                    'current_stock' => $physicalStock,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            if ($updated === false) {
                throw new \RuntimeException(
                    'Gagal memperbarui stok produk.'
                );
            }

            // Simpan riwayat pergerakan stok.
            $inserted = $db->table('stock_movements')
                ->insert([
                    'company_id' => Tenant::id(),
                    'product_id' => $productId,
                    'reference_type' => 'adjustment',
                    'reference_id' => null,
                    'movement_type' => 'adjustment',
                    'quantity_in' => $quantityIn,
                    'quantity_out' => $quantityOut,
                    'unit_cost' => $averageCost,
                    'balance_qty' => $physicalStock,
                    'balance_value' => $balanceValue,
                    'notes' => $notes,
                    'created_by' => session()->get('user_id'),
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

            if ($inserted === false || $db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan riwayat penyesuaian stok.'
                );
            }

            // Pastikan transaksi berhasil.
            $db->transCommit();

            return redirect()->to(
                site_url('inventory/stock-adjustments')
            )->with(
                'success',
                'Penyesuaian stok berhasil disimpan.'
            );

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'Stock Adjustment: ' . $e->getMessage()
            );

            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }
}
