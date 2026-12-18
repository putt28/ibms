<?php

namespace App\Controllers;

use App\Libraries\Tenant;
use App\Controllers\BaseController;

class Sales extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $companyId = Tenant::id();

        $sales = $db->table('sales s')
            ->select('s.*, c.customer_name, c.customer_code')
            ->join(
                'customers c',
                'c.id = s.customer_id AND c.company_id = s.company_id'
            )
            ->where('s.company_id', $companyId)
            ->orderBy('s.id', 'DESC')
            ->get()
            ->getResultArray();

        $stats = $db->table('sales')
            ->select("
                COUNT(*) AS total_transactions,
                COALESCE(SUM(grand_total), 0) AS total_sales,
                COALESCE(SUM(paid_amount), 0) AS total_paid
            ", false)
            ->where('company_id', $companyId)
            ->where('status', 'completed')
            ->get()
            ->getRowArray();

        return view('sales/index', [
            'title' => 'Sales Management',
            'sales' => $sales,
            'stats' => $stats
        ]);
    }

    public function create()
    {
        $db = \Config\Database::connect();
        $companyId = Tenant::id();

        $customers = $db->table('customers')
            ->where('company_id', $companyId)
            ->where('status', 'active')
            ->orderBy('customer_name', 'ASC')
            ->get()
            ->getResultArray();

        $products = $db->table('products')
            ->where('company_id', $companyId)
            ->where('status', 'active')
            ->where('current_stock >', 0)
            ->orderBy('product_name', 'ASC')
            ->get()
            ->getResultArray();

        return view('sales/create', [
            'title' => 'Transaksi Penjualan',
            'customers' => $customers,
            'products' => $products
        ]);
    }

    public function store()
    {
        $rules = [
            'customer_id' => 'required|is_natural_no_zero',
            'product_id' => 'required',
            'quantity' => 'required',
            'discount' => 'permit_empty|decimal|greater_than_equal_to[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $customerId = (int) $this->request->getPost('customer_id');
        $productIds = $this->request->getPost('product_id');
        $quantities = $this->request->getPost('quantity');
        $discount = (float) ($this->request->getPost('discount') ?? 0);
        $notes = trim((string) $this->request->getPost('notes'));

        if (
            !is_array($productIds) ||
            !is_array($quantities) ||
            count($productIds) === 0 ||
            count($productIds) !== count($quantities)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data produk tidak valid.');
        }

        $db = \Config\Database::connect();
        $companyId = Tenant::id();

        $db->transBegin();

        try {
            $customer = $db->table('customers')
                ->where('id', $customerId)
                ->where('company_id', $companyId)
                ->where('status', 'active')
                ->get()
                ->getRowArray();

            if (!$customer) {
                throw new \RuntimeException('Pelanggan tidak valid.');
            }

            $items = [];
            $subtotal = 0;
            $totalCost = 0;

            foreach ($productIds as $index => $productId) {
                $productId = (int) $productId;
                $quantity = (float) $quantities[$index];

                if (
                    $productId <= 0 ||
                    !is_finite($quantity) ||
                    $quantity <= 0
                ) {
                    throw new \RuntimeException(
                        'Produk atau kuantitas tidak valid.'
                    );
                }

                if (isset($items[$productId])) {
                    throw new \RuntimeException(
                        'Produk yang sama tidak boleh dimasukkan dua kali.'
                    );
                }

                $product = $db->query(
                    "SELECT * FROM products
                     WHERE id = ?
                     AND company_id = ?
                     AND status = 'active'
                     FOR UPDATE",
                    [$productId, $companyId]
                )->getRowArray();

                if (!$product) {
                    throw new \RuntimeException(
                        'Produk tidak ditemukan.'
                    );
                }

                $stock = (float) $product['current_stock'];

                if ($quantity > $stock) {
                    throw new \RuntimeException(
                        'Stok produk ' . $product['product_name'] .
                        ' tidak mencukupi. Stok tersedia: ' . $stock
                    );
                }

                $price = (float) $product['selling_price'];
                $cost = (float) $product['average_cost'];

                $lineTotal = round($quantity * $price, 2);

                $items[$productId] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                    'cost' => $cost,
                    'subtotal' => $lineTotal
                ];

                $subtotal += $lineTotal;
                $totalCost += $quantity * $cost;
            }

            if ($discount > $subtotal) {
                throw new \RuntimeException(
                    'Diskon tidak boleh melebihi subtotal.'
                );
            }

            $grandTotal = round($subtotal - $discount, 2);

            $invoice = 'INV-' . date('Ymd') . '-' .
                strtoupper(bin2hex(random_bytes(3)));

            $inserted = $db->table('sales')->insert([
                'company_id' => $companyId,
                'invoice_number' => $invoice,
                'customer_id' => $customerId,
                'sale_date' => date('Y-m-d H:i:s'),
                'subtotal' => round($subtotal, 2),
                'discount' => round($discount, 2),
                'grand_total' => $grandTotal,
                'paid_amount' => 0,
                'payment_status' => 'unpaid',
                'status' => 'completed',
                'notes' => $notes,
                'created_by' => session()->get('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            ]);

            if ($inserted === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan transaksi penjualan.'
                );
            }

            $saleId = (int) $db->insertID();

            if ($saleId <= 0) {
                throw new \RuntimeException(
                    'ID transaksi penjualan tidak ditemukan.'
                );
            }

            foreach ($items as $productId => $item) {
                $product = $item['product'];
                $quantity = $item['quantity'];

                $newStock = round(
                    (float) $product['current_stock'] - $quantity,
                    3
                );

                $db->table('sales_items')->insert([
                    'company_id' => $companyId,
                    'sales_id' => $saleId,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'selling_price' => $item['price'],
                    'cost_price' => $item['cost'],
                    'subtotal' => $item['subtotal']
                ]);

                $newValue = round(
                    $newStock * $item['cost'],
                    2
                );

                $db->table('products')
                    ->where('id', $productId)
                    ->where('company_id', $companyId)
                    ->update([
                        'current_stock' => $newStock,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);

                $db->table('stock_movements')->insert([
                    'company_id' => $companyId,    
                    'product_id' => $productId,
                    'reference_type' => 'sales',
                    'reference_id' => $saleId,
                    'movement_type' => 'out',
                    'quantity_in' => 0,
                    'quantity_out' => $quantity,
                    'unit_cost' => $item['cost'],
                    'balance_qty' => $newStock,
                    'balance_value' => $newValue,
                    'notes' => 'Penjualan ' . $invoice,
                    'created_by' => session()->get('user_id'),
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi database gagal.'
                );
            }

            $db->transCommit();

            return redirect()->to(
                site_url('sales/detail/' . $saleId)
            )->with('success', 'Transaksi penjualan berhasil disimpan.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Sales Store: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $db = \Config\Database::connect();
        $companyId = Tenant::id();

        $sale = $db->table('sales s')
            ->select('s.*, c.customer_name, c.customer_code, c.phone, c.address')
            ->join(
                'customers c',
                'c.id = s.customer_id AND c.company_id = s.company_id'
            )
            ->where('s.id', $id)
            ->where('s.company_id', $companyId)
            ->get()
            ->getRowArray();

        if (!$sale) {
            return redirect()->to(site_url('sales'))
                ->with('error', 'Transaksi tidak ditemukan.');
        }

        $items = $db->table('sales_items si')
            ->select('si.*, p.product_code, p.product_name, u.unit_symbol')
            ->join(
                'products p',
                'p.id = si.product_id AND p.company_id = ' . (int) $companyId
            )
            ->join('units u', 'u.id = p.unit_id')
            ->where('si.sales_id', $id)
            ->get()
            ->getResultArray();

        $payments = $db->table('payments p')
            ->join(
                'sales s',
                's.id = p.sales_id'
            )
            ->where('p.sales_id', $id)
            ->where('s.company_id', $companyId)
            ->orderBy('p.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('sales/show', [
            'title' => 'Detail Penjualan',
            'sale' => $sale,
            'items' => $items,
            'payments' => $payments
        ]);
    }

    public function payment(int $id)
    {
        $db = \Config\Database::connect();
        $companyId = Tenant::id();

        $db->transException(true);
        $db->transBegin();

        try {
            $sale = $db->query(
                'SELECT id, status, grand_total, paid_amount,
                        payment_status
                 FROM sales
                 WHERE id = ?
                 AND company_id = ?
                 FOR UPDATE',
                [$id, $companyId]
            )->getRowArray();

            if (!$sale) {
                throw new \RuntimeException(
                    'Transaksi penjualan tidak ditemukan.'
                );
            }

            if ($sale['status'] !== 'completed') {
                throw new \RuntimeException(
                    'Transaksi sudah dibatalkan dan tidak dapat menerima pembayaran.'
                );
            }

            $amountInput = trim(
                (string) $this->request->getPost('amount')
            );

            $method = (string) $this->request->getPost('payment_method');

            if (!preg_match(
                '/^\d{1,16}(?:\.\d{1,2})?$/',
                $amountInput
            )) {
                throw new \RuntimeException(
                    'Nominal pembayaran harus berupa angka positif dengan maksimal 2 angka desimal. Gunakan titik sebagai pemisah desimal.'
                );
            }

            $amount = round((float) $amountInput, 2);

            if (!is_finite($amount) || $amount <= 0) {
                throw new \RuntimeException(
                    'Nominal pembayaran harus lebih dari nol.'
                );
            }

            if (!in_array($method, ['cash', 'transfer', 'other'], true)) {
                throw new \RuntimeException(
                    'Metode pembayaran tidak valid.'
                );
            }

            $grandTotal = round((float) $sale['grand_total'], 2);
            $oldPaid = round((float) $sale['paid_amount'], 2);
            $remaining = round($grandTotal - $oldPaid, 2);

            if ($remaining <= 0) {
                throw new \RuntimeException('Transaksi sudah lunas.');
            }

            if ($amount > $remaining) {
                throw new \RuntimeException(
                    'Nominal pembayaran melebihi sisa tagihan.'
                );
            }

            $newPaid = round($oldPaid + $amount, 2);

            $paymentStatus = $newPaid >= $grandTotal
                ? 'paid'
                : 'partial';

            $now = date('Y-m-d H:i:s');

            $inserted = $db->table('payments')->insert([
                'company_id' => $companyId,
                'sales_id' => $id,
                'payment_date' => $now,
                'amount' => $amount,
                'payment_method' => $method,
                'reference_number' => trim(
                    (string) $this->request->getPost('reference_number')
                ) ?: null,
                'notes' => trim(
                    (string) $this->request->getPost('notes')
                ) ?: null,
                'created_by' => session()->get('user_id'),
                'created_at' => $now
            ]);

            if (!$inserted) {
                throw new \RuntimeException(
                    'Gagal menyimpan riwayat pembayaran.'
                );
            }

            $updated = $db->table('sales')
                ->where('id', $id)
                ->where('company_id', $companyId)
                ->where('status', 'completed')
                ->update([
                    'paid_amount' => $newPaid,
                    'payment_status' => $paymentStatus,
                    'updated_at' => $now
                ]);

            if (!$updated || $db->affectedRows() !== 1) {
                throw new \RuntimeException(
                    'Gagal memperbarui pembayaran Sales.'
                );
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi pembayaran gagal.'
                );
            }

            $db->transCommit();

            return redirect()
                ->to(site_url('sales/detail/' . $id))
                ->with('success', 'Pembayaran berhasil dicatat.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Sales Payment ID ' . $id . ': ' . $e->getMessage()
            );

            return redirect()
                ->to(site_url('sales/detail/' . $id))
                ->with('error', $e->getMessage());
        }
    }

    public function invoice(int $id)
    {
        $db = \Config\Database::connect();
        $companyId = Tenant::id();

        $sale = $db->table('sales s')
            ->select('s.*, c.customer_name, c.customer_code, c.phone, c.address')
            ->join(
                'customers c',
                'c.id = s.customer_id AND c.company_id = s.company_id'
            )
            ->where('s.id', $id)
            ->where('s.company_id', $companyId)
            ->get()
            ->getRowArray();

        if (!$sale) {
            return redirect()->to(site_url('sales'))
                ->with('error', 'Invoice tidak ditemukan.');
        }

        $items = $db->table('sales_items si')
            ->select('si.*, p.product_code, p.product_name, u.unit_symbol')
            ->join(
                'products p',
                'p.id = si.product_id AND p.company_id = ' . (int) $companyId
            )
            ->join('units u', 'u.id = p.unit_id')
            ->where('si.sales_id', $id)
            ->get()
            ->getResultArray();

        return view('sales/invoice', [
            'title' => 'Invoice ' . $sale['invoice_number'],
            'sale' => $sale,
            'items' => $items
        ]);
    }

    public function cancel(int $id)
    {
        // authorization (sales.delete) is enforced by the route filter

        $db = \Config\Database::connect();
        $companyId = Tenant::id();

        $db->transException(true);
        $db->transBegin();

        try {
            $sale = $db->query(
                'SELECT id, invoice_number, status,
                        paid_amount, payment_status
                 FROM sales
                 WHERE id = ?
                 AND company_id = ?
                 FOR UPDATE',
                [$id, $companyId]
            )->getRowArray();

            if (!$sale) {
                throw new \RuntimeException(
                    'Transaksi penjualan tidak ditemukan.'
                );
            }

            if ($sale['status'] !== 'completed') {
                throw new \RuntimeException(
                    'Transaksi ini sudah dibatalkan.'
                );
            }

            if (
                (float) $sale['paid_amount'] > 0 ||
                $sale['payment_status'] !== 'unpaid'
            ) {
                throw new \RuntimeException(
                    'Transaksi sudah memiliki pembayaran. Selesaikan proses refund terlebih dahulu.'
                );
            }

            $paymentCount = $db->table('payments')
                ->where('company_id', $companyId)
                ->where('sales_id', $id)
                ->countAllResults();

            if ($paymentCount > 0) {
                throw new \RuntimeException(
                    'Riwayat pembayaran ditemukan. Transaksi tidak dapat dibatalkan otomatis.'
                );
            }

            $existingReversal = $db->table('stock_movements')
                ->where('company_id', $companyId)
                ->where('reference_type', 'sales_cancel')
                ->where('reference_id', $id)
                ->where('movement_type', 'reversal')
                ->countAllResults();

            if ($existingReversal > 0) {
                throw new \RuntimeException(
                    'Pengembalian stok untuk transaksi ini sudah tercatat.'
                );
            }

            $items = $db->table('sales_items si')
                ->select('si.id, si.product_id, si.quantity, si.cost_price')
                ->join('sales s', 's.id = si.sales_id')
                ->where('si.sales_id', $id)
                ->where('s.company_id', $companyId)
                ->orderBy('si.product_id', 'ASC')
                ->orderBy('si.id', 'ASC')
                ->get()
                ->getResultArray();

            if (!$items) {
                throw new \RuntimeException(
                    'Detail barang penjualan tidak ditemukan.'
                );
            }

            $returns = [];

            foreach ($items as $item) {
                $productId = (int) $item['product_id'];
                $quantity = (float) $item['quantity'];
                $costPrice = (float) $item['cost_price'];

                if (
                    $productId <= 0 ||
                    $quantity <= 0 ||
                    !is_finite($quantity) ||
                    !is_finite($costPrice) ||
                    $costPrice < 0
                ) {
                    throw new \RuntimeException(
                        'Detail penjualan mengandung data tidak valid.'
                    );
                }

                if (!isset($returns[$productId])) {
                    $returns[$productId] = [
                        'quantity' => 0.0,
                        'value' => 0.0
                    ];
                }

                $returns[$productId]['quantity'] += $quantity;
                $returns[$productId]['value'] += $quantity * $costPrice;
            }

            ksort($returns, SORT_NUMERIC);

            $now = date('Y-m-d H:i:s');
            $userId = (int) session()->get('user_id');

            foreach ($returns as $productId => $return) {
                $product = $db->query(
                    'SELECT id, product_name, current_stock, average_cost
                     FROM products
                     WHERE id = ?
                     AND company_id = ?
                     FOR UPDATE',
                    [$productId, $companyId]
                )->getRowArray();

                if (!$product) {
                    throw new \RuntimeException(
                        'Produk ID ' . $productId . ' tidak ditemukan.'
                    );
                }

                $oldStock = (float) $product['current_stock'];
                $oldAverage = (float) $product['average_cost'];

                $returnQty = round($return['quantity'], 3);
                $returnValue = round($return['value'], 2);
                $newStock = round($oldStock + $returnQty, 3);

                if (
                    $oldStock < 0 ||
                    $oldAverage < 0 ||
                    $returnQty <= 0 ||
                    $newStock <= 0
                ) {
                    throw new \RuntimeException(
                        'Saldo stok tidak valid untuk produk ' .
                        $product['product_name']
                    );
                }

                $oldValue = round($oldStock * $oldAverage, 2);
                $newValue = round($oldValue + $returnValue, 2);

                $newAverage = round($newValue / $newStock, 2);

                $storedBalanceValue = round(
                    $newStock * $newAverage,
                    2
                );

                $updated = $db->table('products')
                    ->where('id', $productId)
                    ->where('company_id', $companyId)
                    ->update([
                        'current_stock' => $newStock,
                        'average_cost' => $newAverage,
                        'updated_at' => $now
                    ]);

                if (!$updated) {
                    throw new \RuntimeException(
                        'Gagal mengembalikan stok produk.'
                    );
                }

                $inserted = $db->table('stock_movements')
                    ->insert([
                        'company_id' => $companyId,
                        'product_id' => $productId,
                        'reference_type' => 'sales_cancel',
                        'reference_id' => $id,
                        'movement_type' => 'reversal',
                        'quantity_in' => $returnQty,
                        'quantity_out' => 0,
                        'unit_cost' => round(
                            $returnValue / $returnQty,
                            2
                        ),
                        'balance_qty' => $newStock,
                        'balance_value' => $storedBalanceValue,
                        'notes' => 'Pembatalan penjualan ' .
                            $sale['invoice_number'],
                        'created_by' => $userId > 0 ? $userId : null,
                        'created_at' => $now
                    ]);

                if (!$inserted) {
                    throw new \RuntimeException(
                        'Gagal mencatat stock reversal.'
                    );
                }
            }

            $updatedSale = $db->table('sales')
                ->where('id', $id)
                ->where('company_id', $companyId)
                ->where('status', 'completed')
                ->update([
                    'status' => 'cancelled',
                    'updated_at' => $now
                ]);

            if (!$updatedSale || $db->affectedRows() !== 1) {
                throw new \RuntimeException(
                    'Gagal mengubah status penjualan.'
                );
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi database gagal.'
                );
            }

            $db->transCommit();

            return redirect()
                ->to(site_url('sales/detail/' . $id))
                ->with(
                    'success',
                    'Penjualan berhasil dibatalkan. Stok telah dikembalikan.'
                );

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Cancel Sale ID ' . $id . ': ' . $e->getMessage()
            );

            return redirect()
                ->to(site_url('sales/detail/' . $id))
                ->with('error', $e->getMessage());
        }
    }
}
