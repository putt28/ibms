<?php

namespace App\Controllers;

use App\Libraries\Tenant;
use App\Models\SupplierModel;

class Suppliers extends BaseController
{
    protected SupplierModel $suppliers;

    public function __construct()
    {
        $this->suppliers = new SupplierModel();
    }

    // =====================================
    // 1. DAFTAR SUPPLIER
    // =====================================
    public function index()
    {
        $companyId = Tenant::id();

        $suppliers = $this->suppliers
            ->where('company_id', $companyId)
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('suppliers/index', [
            'title' => 'Supplier Management',
            'suppliers' => $suppliers,
        ]);
    }

    // =====================================
    // 2. FORM TAMBAH SUPPLIER
    // =====================================
    public function createForm()
    {
        $companyId = Tenant::id();

        return view('suppliers/create', [
            'title' => 'Tambah Supplier'
        ]);
    }

    // =====================================
    // 3. SIMPAN SUPPLIER BARU
    // =====================================
    public function store()
    {
        $companyId = Tenant::id();

        $rules = [
            'supplier_name' =>
                'required|min_length[2]|max_length[150]',
            'contact_person' =>
                'permit_empty|max_length[100]',
            'phone' =>
                'permit_empty|max_length[20]',
            'email' =>
                'permit_empty|valid_email|max_length[150]',
            'address' =>
                'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'errors',
                    $this->validator->getErrors()
                );
        }

        // Cek duplikasi supplier dalam perusahaan
        $supplierName = trim(
            (string) $this->request
                ->getPost('supplier_name')
        );

        $existing = $this->suppliers
            ->where('company_id', $companyId)
            ->where('supplier_name', $supplierName)
            ->first();

        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Supplier sudah terdaftar di perusahaan ini.'
                );
        }

        // Generate kode supplier unik
        $supplierCode = 'SUP-' . date('ymd') . '-' .
            strtoupper(bin2hex(random_bytes(3)));

        // Company ID berasal dari session,
        // bukan dari input pengguna.
        $saved = $this->suppliers->insert([
            'company_id' => $companyId,
            'supplier_code' => $supplierCode,
            'supplier_name' => $supplierName,
            'contact_person' => $this->request
                ->getPost('contact_person'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'address' => $this->request->getPost('address'),
            'status' => 'active',
        ]);

        if ($saved === false) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan supplier.'
                );
        }

        return redirect()
            ->to(site_url('suppliers'))
            ->with(
                'success',
                'Supplier berhasil ditambahkan.'
            );
    }

    // =====================================
    // 4. DETAIL SUPPLIER
    // =====================================
    public function show(int $id)
    {
        $companyId = Tenant::id();

        $supplier = $this->suppliers
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$supplier) {
            return redirect()
                ->to(site_url('suppliers'))
                ->with(
                    'error',
                    'Supplier tidak ditemukan.'
                );
        }

        return view('suppliers/show', [
            'supplier' => $supplier,
        ]);
    }

    // =====================================
    // 5. FORM EDIT SUPPLIER
    // =====================================
    public function edit(int $id)
    {
        $companyId = Tenant::id();

        $supplier = $this->suppliers
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$supplier) {
            return redirect()
                ->to(site_url('suppliers'))
                ->with(
                    'error',
                    'Supplier tidak ditemukan.'
                );
        }

        return view('suppliers/edit', [
            'supplier' => $supplier,
        ]);
    }

    // =====================================
    // 6. UPDATE SUPPLIER
    // =====================================
    public function update(int $id)
    {
        $companyId = Tenant::id();

        $supplier = $this->suppliers
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$supplier) {
            return redirect()
                ->to(site_url('suppliers'))
                ->with(
                    'error',
                    'Supplier tidak ditemukan.'
                );
        }

        $rules = [
            'supplier_name' =>
                'required|min_length[2]|max_length[150]',
            'contact_person' =>
                'permit_empty|max_length[100]',
            'phone' =>
                'permit_empty|max_length[20]',
            'email' =>
                'permit_empty|valid_email|max_length[150]',
            'address' =>
                'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'errors',
                    $this->validator->getErrors()
                );
        }

        $supplierName = trim(
            (string) $this->request
                ->getPost('supplier_name')
        );

        // Cegah duplikasi selain data sendiri
        $duplicate = $this->suppliers
            ->where('company_id', $companyId)
            ->where('supplier_name', $supplierName)
            ->where('id !=', $id)
            ->first();

        if ($duplicate) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Nama supplier sudah digunakan.'
                );
        }

        // Update dengan pembatasan perusahaan
        $db = \Config\Database::connect();

        $updated = $db->table('suppliers')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->update([
                'supplier_name' => $supplierName,
                'contact_person' => $this->request
                    ->getPost('contact_person'),
                'phone' => $this->request
                    ->getPost('phone'),
                'email' => $this->request
                    ->getPost('email'),
                'address' => $this->request
                    ->getPost('address'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        if (!$updated === false) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal memperbarui supplier.'
                );
        }

        return redirect()
            ->to(site_url('suppliers'))
            ->with(
                'success',
                'Data supplier berhasil diperbarui.'
            );
    }

    // =====================================
    // 7. NONAKTIFKAN SUPPLIER
    // =====================================
    public function deactivate(int $id)
    {
        $companyId = Tenant::id();

        $db = \Config\Database::connect();

        $supplier = $db->table('suppliers')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->get()
            ->getRowArray();

        if (!$supplier) {
            return redirect()
                ->to(site_url('suppliers'))
                ->with(
                    'error',
                    'Supplier tidak ditemukan.'
                );
        }

        $updated = $db->table('suppliers')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->update([
                'status' => 'inactive',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        if (!$updated) {
            return redirect()
                ->to(site_url('suppliers'))
                ->with(
                    'error',
                    'Gagal menonaktifkan supplier.'
                );
        }

        return redirect()
            ->to(site_url('suppliers'))
            ->with(
                'success',
                'Supplier berhasil dinonaktifkan.'
            );
    }

    // =====================================
    // 8. AKTIFKAN SUPPLIER
    // =====================================
    public function activate(int $id)
    {
        $companyId = Tenant::id();

        $db = \Config\Database::connect();

        $supplier = $db->table('suppliers')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->get()
            ->getRowArray();

        if (!$supplier) {
            return redirect()
                ->to(site_url('suppliers'))
                ->with(
                    'error',
                    'Supplier tidak ditemukan.'
                );
        }

        $updated = $db->table('suppliers')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->update([
                'status' => 'active',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        if (!$updated) {
            return redirect()
                ->to(site_url('suppliers'))
                ->with(
                    'error',
                    'Gagal mengaktifkan supplier.'
                );
        }

        return redirect()
            ->to(site_url('suppliers'))
            ->with(
                'success',
                'Supplier berhasil diaktifkan.'
            );
    }
}
