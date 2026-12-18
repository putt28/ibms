<?php

namespace App\Controllers;

use App\Libraries\Tenant;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    protected CategoryModel $categories;

    public function __construct()
    {
        $this->categories = new CategoryModel();
    }

    // =====================================
    // DAFTAR KATEGORI PER PERUSAHAAN
    // =====================================
    public function index()
    {
        $companyId = Tenant::id();

        return view('inventory/categories/index', [
            'categories' => $this->categories
                ->where('company_id', $companyId)
                ->orderBy('id', 'DESC')
                ->findAll()
        ]);
    }

    // =====================================
    // FORM TAMBAH KATEGORI
    // =====================================
    public function createForm()
    {
        Tenant::id();

        return view('inventory/categories/create');
    }

    // =====================================
    // SIMPAN KATEGORI
    // =====================================
    public function store()
    {
        $companyId = Tenant::id();

        $rules = [
            'category_name' =>
                'required|min_length[2]|max_length[100]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $categoryName = trim(
            (string) $this->request->getPost('category_name')
        );

        // Cek duplikasi hanya pada perusahaan ini
        $existing = $this->categories
            ->where('company_id', $companyId)
            ->where('category_name', $categoryName)
            ->first();

        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Kategori sudah tersedia di perusahaan ini.'
                );
        }

        $saved = $this->categories->insert([
            'company_id' => $companyId,
            'category_name' => $categoryName,
            'description' => $this->request->getPost('description')
        ]);

        if ($saved === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan kategori.');
        }

        return redirect()
            ->to(site_url('inventory/categories'))
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // =====================================
    // FORM EDIT KATEGORI
    // =====================================
    public function edit(int $id)
    {
        $companyId = Tenant::id();

        $category = $this->categories
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$category) {
            return redirect()
                ->to(site_url('inventory/categories'))
                ->with('error', 'Kategori tidak ditemukan.');
        }

        return view('inventory/categories/edit', [
            'category' => $category
        ]);
    }

    // =====================================
    // UPDATE KATEGORI
    // =====================================
    public function update(int $id)
    {
        $companyId = Tenant::id();

        $category = $this->categories
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$category) {
            return redirect()
                ->to(site_url('inventory/categories'))
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'category_name' =>
                'required|min_length[2]|max_length[100]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $categoryName = trim(
            (string) $this->request->getPost('category_name')
        );

        // Cegah nama ganda dalam satu perusahaan
        $duplicate = $this->categories
            ->where('company_id', $companyId)
            ->where('category_name', $categoryName)
            ->where('id !=', $id)
            ->first();

        if ($duplicate) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama kategori sudah digunakan.');
        }

        $db = \Config\Database::connect();

        $updated = $db->table('categories')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->update([
                'category_name' => $categoryName,
                'description' => $this->request->getPost('description'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

        if (!$updated) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kategori.');
        }

        return redirect()
            ->to(site_url('inventory/categories'))
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // =====================================
    // HAPUS KATEGORI
    // =====================================
    public function delete(int $id)
    {
        $companyId = Tenant::id();

        $category = $this->categories
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$category) {
            return redirect()
                ->to(site_url('inventory/categories'))
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $db = \Config\Database::connect();

        // Periksa produk yang memakai kategori
        $used = $db->table('products')
            ->where('category_id', $id)
            ->where('company_id', $companyId)
            ->countAllResults();

        if ($used > 0) {
            return redirect()
                ->to(site_url('inventory/categories'))
                ->with(
                    'error',
                    'Kategori tidak dapat dihapus karena masih digunakan produk.'
                );
        }

        $deleted = $db->table('categories')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->delete();

        if (!$deleted) {
            return redirect()
                ->to(site_url('inventory/categories'))
                ->with('error', 'Gagal menghapus kategori.');
        }

        return redirect()
            ->to(site_url('inventory/categories'))
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
