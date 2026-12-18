<?php

namespace App\Controllers;

use App\Libraries\Tenant;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\UnitModel;
use App\Models\StockMovementModel;

class Products extends BaseController
{
    protected ProductModel $products;
    protected CategoryModel $categories;
    protected UnitModel $units;
    protected StockMovementModel $movements;

    public function __construct()
    {
        $this->products = new ProductModel();
        $this->categories = new CategoryModel();
        $this->units = new UnitModel();
        $this->movements = new StockMovementModel();
    }

    // =====================================
    // NORMALISASI HARGA JUAL
    // =====================================
    private function normalizeSellingPrice(string $value): ?string
    {
        $value = trim($value);

        if (!preg_match(
            '/^(?:\d+|\d{1,3}(?:\.\d{3})+)$/',
            $value
        )) {
            return null;
        }

        return str_replace('.', '', $value);
    }

    // =====================================
    // FORM TAMBAH PRODUK
    // =====================================
    public function createForm()
    {
        $companyId = Tenant::id();

        return view('inventory/create', [
            'categories' => $this->categories
                ->where('company_id', $companyId)
                ->findAll(),

            'units' => $this->units
                ->where('company_id', $companyId)
                ->findAll(),
        ]);
    }

    // =====================================
    // SIMPAN PRODUK BARU
    // =====================================
    public function create()
    {
        $companyId = Tenant::id();

        $rules = [
            'product_name' =>
                'required|min_length[2]|max_length[150]',

            'category_id' =>
                'required|is_natural_no_zero',

            'unit_id' =>
                'required|is_natural_no_zero',

            'purchase_price' =>
                'required|decimal|greater_than_equal_to[0]',

            'selling_price' =>
                'required|decimal|greater_than_equal_to[0]',

            'initial_stock' =>
                'required|decimal|greater_than_equal_to[0]',

            'minimum_stock' =>
                'required|decimal|greater_than_equal_to[0]',
        ];

        $data = $this->request->getPost();

        $data['selling_price'] = $this->normalizeSellingPrice(
            (string) ($data['selling_price'] ?? '')
        );

        if ($data['selling_price'] === null) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Format Harga Jual tidak valid.'
                );
        }

        $validation = \Config\Services::validation();
        $validation->setRules($rules);

        if (!$validation->run($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $categoryId = (int) $data['category_id'];
        $unitId = (int) $data['unit_id'];

        // Pastikan kategori milik perusahaan ini
        $category = $this->categories
            ->where('id', $categoryId)
            ->where('company_id', $companyId)
            ->first();

        // Pastikan satuan milik perusahaan ini
        $unit = $this->units
            ->where('id', $unitId)
            ->where('company_id', $companyId)
            ->first();

        if (!$category || !$unit) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Kategori atau satuan tidak valid untuk perusahaan ini.'
                );
        }

        $initialStock = (float) $data['initial_stock'];
        $purchasePrice = (float) $data['purchase_price'];

        $db = \Config\Database::connect();

        $productCode = 'PRD-' . date('ymd') . '-' .
            strtoupper(bin2hex(random_bytes(3)));

        $db->transBegin();

        try {

            // =====================================
            // SIMPAN PRODUK PER PERUSAHAAN
            // =====================================
            $productId = $this->products->insert([
                'company_id' => $companyId,
                'category_id' => $categoryId,
                'unit_id' => $unitId,
                'product_code' => $productCode,
                'product_name' => trim(
                    (string) $data['product_name']
                ),
                'purchase_price' => $purchasePrice,
                'selling_price' => $data['selling_price'],
                'average_cost' => $purchasePrice,
                'current_stock' => $initialStock,
                'minimum_stock' => $data['minimum_stock'],
                'description' => $data['description'] ?? null,
                'status' => 'active',
            ], true);

            if (!$productId) {
                throw new \RuntimeException(
                    'Gagal menyimpan produk.'
                );
            }

            // =====================================
            // CATAT MUTASI STOK AWAL
            // =====================================
            if ($initialStock > 0) {

                $saved = $this->movements->insert([
                    'company_id' => $companyId,
                    'product_id' => $productId,
                    'reference_type' => 'initial',
                    'movement_type' => 'initial',
                    'quantity_in' => $initialStock,
                    'quantity_out' => 0,
                    'unit_cost' => $purchasePrice,
                    'balance_qty' => $initialStock,
                    'balance_value' =>
                        $initialStock * $purchasePrice,
                    'notes' => 'Stok awal produk',
                    'created_by' => session()->get('user_id'),
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                if (!$saved) {
                    throw new \RuntimeException(
                        'Gagal mencatat stok awal.'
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
                ->to(site_url('inventory'))
                ->with(
                    'success',
                    'Produk berhasil ditambahkan.'
                );

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message(
                'error',
                'Create product: ' . $e->getMessage()
            );

            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan produk. Periksa kembali data.'
                );
        }
    }

    // =====================================
    // FORM EDIT PRODUK
    // =====================================
    public function edit(int $id)
    {
        $companyId = Tenant::id();

        $product = $this->products
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$product) {
            return redirect()
                ->to(site_url('inventory'))
                ->with(
                    'error',
                    'Produk tidak ditemukan.'
                );
        }

        return view('inventory/edit', [
            'product' => $product,

            'categories' => $this->categories
                ->where('company_id', $companyId)
                ->findAll(),

            'units' => $this->units
                ->where('company_id', $companyId)
                ->findAll(),
        ]);
    }

    // =====================================
    // UPDATE PRODUK
    // =====================================
    public function update(int $id)
    {
        $companyId = Tenant::id();

        $product = $this->products
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$product) {
            return redirect()
                ->to(site_url('inventory'))
                ->with(
                    'error',
                    'Produk tidak ditemukan.'
                );
        }

        $rules = [
            'product_name' =>
                'required|min_length[2]|max_length[150]',

            'category_id' =>
                'required|is_natural_no_zero',

            'unit_id' =>
                'required|is_natural_no_zero',

            'selling_price' =>
                'required|decimal|greater_than_equal_to[0]',

            'minimum_stock' =>
                'required|decimal|greater_than_equal_to[0]',
        ];

        $data = $this->request->getPost();

        $data['selling_price'] = $this->normalizeSellingPrice(
            (string) ($data['selling_price'] ?? '')
        );

        if ($data['selling_price'] === null) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Format Harga Jual tidak valid.'
                );
        }

        $validation = \Config\Services::validation();
        $validation->setRules($rules);

        if (!$validation->run($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $categoryId = (int) $data['category_id'];
        $unitId = (int) $data['unit_id'];

        $category = $this->categories
            ->where('id', $categoryId)
            ->where('company_id', $companyId)
            ->first();

        $unit = $this->units
            ->where('id', $unitId)
            ->where('company_id', $companyId)
            ->first();

        if (!$category || !$unit) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Kategori atau satuan tidak valid.'
                );
        }

        // Update hanya produk perusahaan ini.
        $db = \Config\Database::connect();

        $updated = $db->table('products')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->update([
                'category_id' => $categoryId,
                'unit_id' => $unitId,
                'product_name' => trim(
                    (string) $data['product_name']
                ),
                'selling_price' => $data['selling_price'],
                'minimum_stock' => $data['minimum_stock'],
                'description' => $data['description'] ?? null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        if (!$updated) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui produk.');
        }

        return redirect()
            ->to(site_url('inventory'))
            ->with(
                'success',
                'Produk berhasil diperbarui.'
            );
    }

    // =====================================
    // DETAIL PRODUK
    // =====================================
    public function show(int $id)
    {
        $companyId = Tenant::id();

        $db = \Config\Database::connect();

        $detail = $db->table('products p')
            ->select('p.*, c.category_name, u.unit_symbol')
            ->join(
                'categories c',
                'c.id = p.category_id'
            )
            ->join(
                'units u',
                'u.id = p.unit_id'
            )
            ->where('p.id', $id)
            ->where('p.company_id', $companyId)
            ->get()
            ->getRowArray();

        if (!$detail) {
            return redirect()
                ->to(site_url('inventory'))
                ->with(
                    'error',
                    'Produk tidak ditemukan.'
                );
        }

        // Mutasi hanya untuk produk yang sudah
        // dipastikan milik perusahaan aktif.
        $movements = $this->movements
            ->where('product_id', $id)
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('inventory/show', [
            'product' => $detail,
            'movements' => $movements,
        ]);
    }

    // =====================================
    // NONAKTIFKAN PRODUK
    // =====================================
    public function delete(int $id)
    {
        $companyId = Tenant::id();

        $db = \Config\Database::connect();

        $product = $db->table('products')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->get()
            ->getRowArray();

        if (!$product) {
            return redirect()
                ->to(site_url('inventory'))
                ->with(
                    'error',
                    'Produk tidak ditemukan.'
                );
        }

        $updated = $db->table('products')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->update([
                'status' => 'inactive',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        if (!$updated) {
            return redirect()
                ->to(site_url('inventory'))
                ->with(
                    'error',
                    'Gagal menonaktifkan produk.'
                );
        }

        return redirect()
            ->to(site_url('inventory'))
            ->with(
                'success',
                'Produk berhasil dinonaktifkan.'
            );
    }
}
