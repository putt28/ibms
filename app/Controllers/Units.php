<?php

namespace App\Controllers;

use App\Libraries\Tenant;
use App\Models\UnitModel;

class Units extends BaseController
{
    protected UnitModel $units;

    public function __construct()
    {
        $this->units = new UnitModel();
    }

    // =====================================
    // DAFTAR SATUAN
    // =====================================
    public function index()
    {
        $companyId = Tenant::id();

        return view('inventory/units/index', [
            'units' => $this->units
                ->where('company_id', $companyId)
                ->orderBy('id', 'DESC')
                ->findAll()
        ]);
    }

    // =====================================
    // FORM TAMBAH SATUAN
    // =====================================
    public function createForm()
    {
        Tenant::id();

        return view('inventory/units/create');
    }

    // =====================================
    // SIMPAN SATUAN
    // =====================================
    public function store()
    {
        $companyId = Tenant::id();

        $rules = [
            'unit_name' =>
                'required|min_length[2]|max_length[50]',
            'unit_symbol' =>
                'required|max_length[20]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $unitName = trim(
            (string) $this->request->getPost('unit_name')
        );

        $unitSymbol = trim(
            (string) $this->request->getPost('unit_symbol')
        );

        // Duplikasi hanya dicek dalam perusahaan ini
        $existing = $this->units
            ->where('company_id', $companyId)
            ->where('unit_symbol', $unitSymbol)
            ->first();

        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Simbol satuan sudah digunakan di perusahaan ini.'
                );
        }

        $saved = $this->units->insert([
            'company_id' => $companyId,
            'unit_name' => $unitName,
            'unit_symbol' => $unitSymbol
        ]);

        if ($saved === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan satuan.');
        }

        return redirect()
            ->to(site_url('inventory/units'))
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

    // =====================================
    // FORM EDIT SATUAN
    // =====================================
    public function edit(int $id)
    {
        $companyId = Tenant::id();

        $unit = $this->units
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$unit) {
            return redirect()
                ->to(site_url('inventory/units'))
                ->with('error', 'Satuan tidak ditemukan.');
        }

        return view('inventory/units/edit', [
            'unit' => $unit
        ]);
    }

    // =====================================
    // UPDATE SATUAN
    // =====================================
    public function update(int $id)
    {
        $companyId = Tenant::id();

        $unit = $this->units
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$unit) {
            return redirect()
                ->to(site_url('inventory/units'))
                ->with('error', 'Satuan tidak ditemukan.');
        }

        $rules = [
            'unit_name' =>
                'required|min_length[2]|max_length[50]',
            'unit_symbol' =>
                'required|max_length[20]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $unitName = trim(
            (string) $this->request->getPost('unit_name')
        );

        $unitSymbol = trim(
            (string) $this->request->getPost('unit_symbol')
        );

        $duplicate = $this->units
            ->where('company_id', $companyId)
            ->where('unit_symbol', $unitSymbol)
            ->where('id !=', $id)
            ->first();

        if ($duplicate) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Simbol satuan sudah digunakan.');
        }

        $db = \Config\Database::connect();

        $updated = $db->table('units')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->update([
                'unit_name' => $unitName,
                'unit_symbol' => $unitSymbol,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

        if (!$updated) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui satuan.');
        }

        return redirect()
            ->to(site_url('inventory/units'))
            ->with('success', 'Satuan berhasil diperbarui.');
    }

    // =====================================
    // HAPUS SATUAN
    // =====================================
    public function delete(int $id)
    {
        $companyId = Tenant::id();

        $unit = $this->units
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$unit) {
            return redirect()
                ->to(site_url('inventory/units'))
                ->with('error', 'Satuan tidak ditemukan.');
        }

        $db = \Config\Database::connect();

        // Jangan hapus satuan jika sedang dipakai
        $used = $db->table('products')
            ->where('unit_id', $id)
            ->where('company_id', $companyId)
            ->countAllResults();

        if ($used > 0) {
            return redirect()
                ->to(site_url('inventory/units'))
                ->with(
                    'error',
                    'Satuan tidak dapat dihapus karena masih digunakan produk.'
                );
        }

        $deleted = $db->table('units')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->delete();

        if (!$deleted) {
            return redirect()
                ->to(site_url('inventory/units'))
                ->with('error', 'Gagal menghapus satuan.');
        }

        return redirect()
            ->to(site_url('inventory/units'))
            ->with('success', 'Satuan berhasil dihapus.');
    }
}
