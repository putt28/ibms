<?php

namespace App\Controllers;

use App\Libraries\Tenant;
use App\Models\CustomerModel;

class Customers extends BaseController
{
    protected CustomerModel $customers;

    public function __construct()
    {
        $this->customers = new CustomerModel();
    }

    // DAFTAR PELANGGAN
    public function index()
    {
        $companyId = Tenant::id();

        return view('sales/customers/index', [
            'title' => 'Data Pelanggan',
            'customers' => $this->customers
                ->where('company_id', $companyId)
                ->orderBy('id', 'DESC')
                ->findAll()
        ]);
    }

    // FORM TAMBAH PELANGGAN
    public function create()
    {
        return view('sales/customers/create', [
            'title' => 'Tambah Pelanggan'
        ]);
    }

    // SIMPAN PELANGGAN
    public function store()
    {
        $companyId = Tenant::id();

        $rules = [
            'customer_name' =>
                'required|min_length[2]|max_length[150]',
            'phone' => 'permit_empty|max_length[30]',
            'email' =>
                'permit_empty|valid_email|max_length[150]',
            'address' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $code = 'CUS-' . date('ymd') . '-' .
            strtoupper(bin2hex(random_bytes(3)));

        $saved = $this->customers->insert([
            'company_id' => $companyId,
            'customer_code' => $code,
            'customer_name' => trim(
                (string) $this->request->getPost('customer_name')
            ),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'address' => $this->request->getPost('address'),
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        if ($saved === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan pelanggan.');
        }

        return redirect()
            ->to(site_url('sales/customers'))
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    // FORM EDIT PELANGGAN
    public function edit(int $id)
    {
        $companyId = Tenant::id();

        $customer = $this->customers
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$customer) {
            return redirect()
                ->to(site_url('sales/customers'))
                ->with('error', 'Pelanggan tidak ditemukan.');
        }

        return view('sales/customers/edit', [
            'title' => 'Edit Pelanggan',
            'customer' => $customer
        ]);
    }

    // UPDATE PELANGGAN
    public function update(int $id)
    {
        $companyId = Tenant::id();

        $customer = $this->customers
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$customer) {
            return redirect()
                ->to(site_url('sales/customers'))
                ->with('error', 'Pelanggan tidak ditemukan.');
        }

        $rules = [
            'customer_name' =>
                'required|min_length[2]|max_length[150]',
            'phone' => 'permit_empty|max_length[30]',
            'email' =>
                'permit_empty|valid_email|max_length[150]',
            'address' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();

        $updated = $db->table('customers')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->update([
                'customer_name' => trim(
                    (string) $this->request
                        ->getPost('customer_name')
                ),
                'phone' => $this->request->getPost('phone'),
                'email' => $this->request->getPost('email'),
                'address' => $this->request->getPost('address'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

        if (!$updated === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui pelanggan.');
        }

        return redirect()
            ->to(site_url('sales/customers'))
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    // NONAKTIFKAN PELANGGAN
    public function deactivate(int $id)
    {
        $companyId = Tenant::id();
        $db = \Config\Database::connect();

        $customer = $db->table('customers')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->get()
            ->getRowArray();

        if (!$customer) {
            return redirect()
                ->to(site_url('sales/customers'))
                ->with('error', 'Pelanggan tidak ditemukan.');
        }

        $updated = $db->table('customers')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->update([
                'status' => 'inactive',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

        if (!$updated === false) {
            return redirect()
                ->to(site_url('sales/customers'))
                ->with('error', 'Gagal menonaktifkan pelanggan.');
        }

        return redirect()
            ->to(site_url('sales/customers'))
            ->with('success', 'Pelanggan berhasil dinonaktifkan.');
    }
}
