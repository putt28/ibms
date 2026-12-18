<?php

namespace App\Controllers;

use App\Libraries\Tenant;
use App\Models\PurchaseOrderModel;
use App\Models\PurchaseOrderItemModel;
use App\Models\SupplierModel;
use App\Models\ProductModel;

class Purchasing extends BaseController
{
    protected PurchaseOrderModel $orders;
    protected PurchaseOrderItemModel $items;
    protected SupplierModel $suppliers;
    protected ProductModel $products;

    public function __construct()
    {
        $this->orders = new PurchaseOrderModel();
        $this->items = new PurchaseOrderItemModel();
        $this->suppliers = new SupplierModel();
        $this->products = new ProductModel();
    }

    // =====================================
    // 1. DAFTAR PURCHASE ORDER
    // =====================================
    public function index()
    {
        $companyId = Tenant::id();
        $db = \Config\Database::connect();

        $orders = $db->table('purchase_orders po')
            ->select('po.*, s.supplier_name')
            ->join(
                'suppliers s',
                's.id = po.supplier_id AND s.company_id = po.company_id'
            )
            ->where('po.company_id', $companyId)
            ->orderBy('po.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('purchasing/index', [
            'orders' => $orders,
        ]);
    }

    // =====================================
    // 2. FORM BUAT PURCHASE ORDER
    // =====================================
    public function createForm()
    {
        $companyId = Tenant::id();

        return view('purchasing/create', [
            'suppliers' => $this->suppliers
                ->where('company_id', $companyId)
                ->where('status', 'active')
                ->findAll(),

            'products' => $this->products
                ->where('company_id', $companyId)
                ->where('status', 'active')
                ->findAll(),
        ]);
    }

    // =====================================
    // 3. SIMPAN PURCHASE ORDER
    // =====================================
    public function store()
    {
        $companyId = Tenant::id();

        $rules = [
            'supplier_id' => 'required|is_natural_no_zero',
            'order_date' => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $supplierId = (int) $this->request
            ->getPost('supplier_id');

        // Pastikan supplier milik perusahaan ini.
        $supplier = $this->suppliers
            ->where('id', $supplierId)
            ->where('company_id', $companyId)
            ->where('status', 'active')
            ->first();

        if (!$supplier) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Supplier tidak valid.');
        }

        $productIds = $this->request->getPost('product_id');
        $quantities = $this->request->getPost('quantity');
        $prices = $this->request->getPost('unit_price');

        if (
            !is_array($productIds) ||
            !is_array($quantities) ||
            !is_array($prices) ||
            count($productIds) === 0 ||
            array_keys($productIds) !== array_keys($quantities) ||
            array_keys($productIds) !== array_keys($prices)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data barang pembelian tidak valid.');
        }

        $lines = [];
        $total = 0;

        foreach ($productIds as $index => $productId) {
            $rawQty = (string) $quantities[$index];
            $rawPrice = (string) $prices[$index];

            if (
                !ctype_digit((string) $productId) ||
                !is_numeric($rawQty) ||
                !is_numeric($rawPrice)
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Format barang, jumlah atau harga tidak valid.');
            }

            $productId = (int) $productId;
            $quantity = (float) $rawQty;
            $price = (float) $rawPrice;

            if (
                $productId <= 0 ||
                !is_finite($quantity) ||
                !is_finite($price) ||
                $quantity <= 0 ||
                $price < 0
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Jumlah atau harga pembelian tidak valid.');
            }

            // Jangan izinkan produk dari perusahaan lain.
            $product = $this->products
                ->where('id', $productId)
                ->where('company_id', $companyId)
                ->where('status', 'active')
                ->first();

            if (!$product) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Produk tidak tersedia untuk perusahaan ini.');
            }

            $subtotal = round($quantity * $price, 2);
            $total += $subtotal;

            $lines[] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'unit_price' => $price,
                'subtotal' => $subtotal,
            ];
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $poNumber = 'PO-' . date('ymd') . '-' .
                strtoupper(bin2hex(random_bytes(3)));

            $poId = $this->orders->insert([
                'company_id' => $companyId,
                'po_number' => $poNumber,
                'supplier_id' => $supplierId,
                'order_date' => $this->request->getPost('order_date'),
                'expected_date' =>
                    $this->request->getPost('expected_date') ?: null,
                'total_amount' => round($total, 2),
                'status' => 'ordered',
                'notes' => $this->request->getPost('notes'),
                'created_by' => session()->get('user_id'),
            ], true);

            if (!$poId) {
                throw new \RuntimeException('Gagal menyimpan PO.');
            }

            foreach ($lines as $line) {
                $line['company_id'] = $companyId;
                $line['purchase_order_id'] = $poId;
                $line['received_quantity'] = 0;

                if (!$this->items->insert($line)) {
                    throw new \RuntimeException(
                        'Gagal menyimpan detail PO.'
                    );
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi database gagal.'
                );
            }

            $db->transCommit();

            return redirect()
                ->to(site_url('purchasing'))
                ->with('success', 'Purchase Order berhasil dibuat.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Create PO: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat Purchase Order.');
        }
    }

    // =====================================
    // 4. FORM PENERIMAAN BARANG
    // =====================================
    public function receiveForm(int $id)
    {
        $companyId = Tenant::id();
        $db = \Config\Database::connect();

        $order = $db->table('purchase_orders po')
            ->select('po.*, s.supplier_name, s.supplier_code')
            ->join(
                'suppliers s',
                's.id = po.supplier_id AND s.company_id = po.company_id'
            )
            ->where('po.id', $id)
            ->where('po.company_id', $companyId)
            ->get()
            ->getRowArray();

        if (!$order) {
            return redirect()
                ->to(site_url('purchasing'))
                ->with('error', 'Purchase Order tidak ditemukan.');
        }

        if (!in_array(
            $order['status'],
            ['ordered', 'partially_received'],
            true
        )) {
            return redirect()
                ->to(site_url('purchasing'))
                ->with('error', 'Purchase Order tidak dapat diterima.');
        }

        $items = $db->table('purchase_order_items poi')
            ->select('poi.*, p.product_code, p.product_name')
            ->join('products p', 'p.id = poi.product_id')
            ->where('poi.purchase_order_id', $id)
            ->where('p.company_id', $companyId)
            ->get()
            ->getResultArray();

        foreach ($items as &$item) {
            $item['remaining_quantity'] =
                (float) $item['quantity'] -
                (float) $item['received_quantity'];
        }

        unset($item);

        return view('purchasing/receive', [
            'order' => $order,
            'items' => $items,
        ]);
    }

    // =====================================
    // 5. PROSES PENERIMAAN BARANG
    // =====================================
    public function receive(int $id)
    {
        $companyId = Tenant::id();
        $db = \Config\Database::connect();

        $receivedInput = $this->request
            ->getPost('received_quantity');

        $costInput = $this->request
            ->getPost('unit_cost');

        if (!is_array($receivedInput) || !is_array($costInput)) {
            return redirect()->back()
                ->with('error', 'Data penerimaan tidak valid.');
        }

        $db->transBegin();

        try {
            // Kunci PO yang benar-benar milik perusahaan.
            $order = $db->query(
                'SELECT * FROM purchase_orders
                 WHERE id = ? AND company_id = ?
                 FOR UPDATE',
                [$id, $companyId]
            )->getRowArray();

            if (!$order) {
                throw new \RuntimeException(
                    'Purchase Order tidak ditemukan.'
                );
            }

            if (!in_array(
                $order['status'],
                ['ordered', 'partially_received'],
                true
            )) {
                throw new \RuntimeException(
                    'Status Purchase Order tidak dapat diproses.'
                );
            }

            // Verifikasi supplier masih milik perusahaan.
            $supplier = $db->table('suppliers')
                ->where('id', $order['supplier_id'])
                ->where('company_id', $companyId)
                ->get()
                ->getRowArray();

            if (!$supplier) {
                throw new \RuntimeException(
                    'Supplier PO tidak valid.'
                );
            }

            // Kunci seluruh detail PO.
            $items = $db->query(
                'SELECT * FROM purchase_order_items
                 WHERE purchase_order_id = ? AND company_id = ?
                 FOR UPDATE',
                [$id, $companyId]
            )->getResultArray();

            if (empty($items)) {
                throw new \RuntimeException(
                    'Detail barang tidak ditemukan.'
                );
            }

            $lines = [];

            foreach ($items as $item) {
                $itemId = (int) $item['id'];

                $rawQty = $receivedInput[$itemId] ?? 0;
                $rawCost = $costInput[$itemId]
                    ?? $item['unit_price'];

                if (!is_numeric($rawQty) || !is_numeric($rawCost)) {
                    throw new \RuntimeException(
                        'Format jumlah atau harga tidak valid.'
                    );
                }

                $qty = (float) $rawQty;
                $cost = (float) $rawCost;

                $remaining =
                    (float) $item['quantity'] -
                    (float) $item['received_quantity'];

                if (
                    !is_finite($qty) ||
                    !is_finite($cost) ||
                    $qty < 0 ||
                    $cost < 0 ||
                    $qty > $remaining + 0.000001
                ) {
                    throw new \RuntimeException(
                        'Jumlah atau harga penerimaan tidak valid.'
                    );
                }

                // Pastikan semua item PO punya produk
                // yang terdaftar pada perusahaan ini.
                $product = $db->table('products')
                    ->where('id', $item['product_id'])
                    ->where('company_id', $companyId)
                    ->get()
                    ->getRowArray();

                if (!$product) {
                    throw new \RuntimeException(
                        'PO memiliki produk yang bukan milik perusahaan ini.'
                    );
                }

                if ($qty > 0) {
                    $lines[] = [
                        'item_id' => $itemId,
                        'product_id' => (int) $item['product_id'],
                        'quantity' => $qty,
                        'unit_cost' => $cost,
                        'subtotal' => round($qty * $cost, 2),
                        'old_received' =>
                            (float) $item['received_quantity'],
                    ];
                }
            }

            if (empty($lines)) {
                throw new \RuntimeException(
                    'Masukkan jumlah barang yang diterima.'
                );
            }

            // Buat nomor Goods Receipt.
            $receiptNumber = 'GR-' . date('ymd') . '-' .
                strtoupper(bin2hex(random_bytes(3)));

            $savedReceipt = $db->table('goods_receipts')->insert([
                'company_id' => $companyId,
                'receipt_number' => $receiptNumber,
                'purchase_order_id' => $id,
                'received_date' => date('Y-m-d'),
                'notes' => $this->request->getPost('notes'),
                'received_by' => session()->get('user_id'),
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if (!$savedReceipt) {
                throw new \RuntimeException(
                    'Gagal menyimpan Goods Receipt.'
                );
            }

            $receiptId = $db->insertID();

            // Proses item satu per satu.
            foreach ($lines as $line) {
                $product = $db->query(
                    'SELECT * FROM products
                     WHERE id = ? AND company_id = ?
                     FOR UPDATE',
                    [$line['product_id'], $companyId]
                )->getRowArray();

                if (!$product) {
                    throw new \RuntimeException(
                        'Produk tidak ditemukan.'
                    );
                }

                $oldStock = (float) $product['current_stock'];
                $oldAverage = (float) $product['average_cost'];

                $qty = $line['quantity'];
                $cost = $line['unit_cost'];

                $newStock = $oldStock + $qty;

                if ($newStock <= 0) {
                    throw new \RuntimeException(
                        'Stok hasil penerimaan tidak valid.'
                    );
                }

                // Metode Moving Average IBMS.
                $newAverage = round(
                    (
                        ($oldStock * $oldAverage) +
                        ($qty * $cost)
                    ) / $newStock,
                    2
                );

                $newValue = round(
                    $newStock * $newAverage,
                    2
                );

                // Simpan detail penerimaan.
                $savedItem = $db
                    ->table('goods_receipt_items')
                    ->insert([
                        'company_id' => $companyId,
                        'goods_receipt_id' => $receiptId,
                        'purchase_order_item_id' =>
                            $line['item_id'],
                        'product_id' => $line['product_id'],
                        'quantity' => $qty,
                        'unit_cost' => $cost,
                        'subtotal' => $line['subtotal'],
                    ]);

                if (!$savedItem) {
                    throw new \RuntimeException(
                        'Gagal menyimpan detail penerimaan.'
                    );
                }

                // Perbarui jumlah diterima pada detail PO.
                $db->table('purchase_order_items')
                    ->where('id', $line['item_id'])
                    ->where('purchase_order_id', $id)
                    ->update([
                        'received_quantity' =>
                            $line['old_received'] + $qty,
                    ]);

                // Perbarui stok hanya milik perusahaan ini.
                $db->table('products')
                    ->where('id', $line['product_id'])
                    ->where('company_id', $companyId)
                    ->update([
                        'current_stock' => $newStock,
                        'average_cost' => $newAverage,
                    ]);

                // Catat mutasi stok.
                $savedMovement = $db
                    ->table('stock_movements')
                    ->insert([
                        'company_id' => $companyId,
                        'product_id' => $line['product_id'],
                        'reference_type' => 'goods_receipt',
                        'reference_id' => $receiptId,
                        'movement_type' => 'in',
                        'quantity_in' => $qty,
                        'quantity_out' => 0,
                        'unit_cost' => $cost,
                        'balance_qty' => $newStock,
                        'balance_value' => $newValue,
                        'notes' => 'Penerimaan barang ' .
                            $receiptNumber,
                        'created_by' => session()->get('user_id'),
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);

                if (!$savedMovement) {
                    throw new \RuntimeException(
                        'Gagal mencatat mutasi stok.'
                    );
                }
            }

            // Hitung status Purchase Order.
            $updatedItems = $db->table('purchase_order_items')
                ->where('purchase_order_id', $id)
                ->get()
                ->getResultArray();

            $allReceived = true;
            $anyReceived = false;

            foreach ($updatedItems as $item) {
                $received = (float) $item['received_quantity'];
                $ordered = (float) $item['quantity'];

                if ($received > 0) {
                    $anyReceived = true;
                }

                if ($received + 0.000001 < $ordered) {
                    $allReceived = false;
                }
            }

            $newStatus = $allReceived
                ? 'received'
                : ($anyReceived ? 'partially_received' : 'ordered');

            $db->table('purchase_orders')
                ->where('id', $id)
                ->where('company_id', $companyId)
                ->update([
                    'status' => $newStatus,
                ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi penerimaan gagal.'
                );
            }

            $db->transCommit();

            return redirect()
                ->to(site_url('purchasing'))
                ->with(
                    'success',
                    'Barang berhasil diterima. Nomor GR: ' .
                    $receiptNumber
                );

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Goods Receipt: ' . $e->getMessage()
            );

            return redirect()->back()
                ->with(
                    'error',
                    'Gagal menerima barang. Periksa data penerimaan.'
                );
        }
    }
}
