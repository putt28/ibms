<?php

namespace App\Controllers;

use App\Libraries\Tenant;

class Employees extends BaseController
{
    // ==========================================
    // DATABASE
    // ==========================================

    private function db()
    {
        return \Config\Database::connect();
    }

    // ==========================================
    // CARI KARYAWAN BERDASARKAN ID
    // ==========================================

    private function findEmployee(int $id): ?array
    {
        $companyId = Tenant::id();
        
        return $this->db()
            ->table('employees')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->get()
            ->getRowArray();
    }

    // ==========================================
    // DAFTAR AKUN LOGIN TERSEDIA
    // ==========================================

    private function availableUsers(?int $employeeId = null): array
    {
        $db = $this->db();
        $companyId = Tenant::id();

        $users = $db->table('users')
            ->select('id, full_name, username, status')
            ->where('company_id', $companyId)
            ->where('status', 'active')
            ->orderBy('full_name', 'ASC')
            ->get()
            ->getResultArray();

        $assignedQuery = $db->table('employees')
            ->select('user_id')
            ->where('company_id', $companyId)
            ->where('user_id IS NOT NULL', null, false);

        if ($employeeId !== null) {
            $assignedQuery->where('id !=', $employeeId);
        }

        $assigned = $assignedQuery
            ->get()
            ->getResultArray();

        $usedIds = array_map(
            'intval',
            array_column($assigned, 'user_id')
        );

        return array_values(
            array_filter(
                $users,
                static function ($user) use ($usedIds) {
                    return !in_array(
                        (int) $user['id'],
                        $usedIds,
                        true
                    );
                }
            )
        );
    }

    // ==========================================
    // AMBIL DATA FORM
    // ==========================================

    private function formData(): array
    {
        $optional = static function ($value): ?string {
            $value = trim((string) $value);

            return $value === '' ? null : $value;
        };

        $userId = $this->request->getPost('user_id');

        return [
            'employee_code' => trim(
                (string) $this->request->getPost('employee_code')
            ),

            'full_name' => trim(
                (string) $this->request->getPost('full_name')
            ),

            'user_id' => ($userId === null || $userId === '')
                ? null
                : trim((string) $userId),

            'gender' => $optional(
                $this->request->getPost('gender')
            ),

            'phone' => $optional(
                $this->request->getPost('phone')
            ),

            'email' => $optional(
                $this->request->getPost('email')
            ),

            'address' => $optional(
                $this->request->getPost('address')
            ),

            'position' => trim(
                (string) $this->request->getPost('position')
            ),

            'department' => $optional(
                $this->request->getPost('department')
            ),

            'join_date' => trim(
                (string) $this->request->getPost('join_date')
            ),

            'employment_type' => trim(
                (string) $this->request->getPost('employment_type')
            ),

            'basic_salary' => trim(
                (string) $this->request->getPost('basic_salary')
            ),
        ];
    }

    // ==========================================
    // VALIDASI DATA KARYAWAN
    // Nama khusus agar tidak bentrok dengan
    // validateData() bawaan CodeIgniter.
    // ==========================================

    private function validateEmployeeData(
        array $data,
        ?int $excludeId = null
    ): array {
        $errors = [];

        $db = $this->db();

        // KODE KARYAWAN
        if (!preg_match(
            '/^[A-Za-z0-9_-]{2,30}$/',
            $data['employee_code']
        )) {
            $errors[] = 'Kode karyawan harus 2–30 karakter '
                . 'dan hanya boleh berisi huruf, angka, '
                . 'underscore, atau strip.';
        }

        $companyId = Tenant::id();

        $codeQuery = $db->table('employees')
            ->where('company_id', $companyId)
            ->where('employee_code', $data['employee_code']);

        if ($excludeId !== null) {
            $codeQuery->where('id !=', $excludeId);
        }

        if ($codeQuery->countAllResults() > 0) {
            $errors[] = 'Kode karyawan sudah digunakan.';
        }

        // NAMA LENGKAP
        if (
            mb_strlen($data['full_name']) < 3
            || mb_strlen($data['full_name']) > 100
        ) {
            $errors[] = 'Nama lengkap harus 3–100 karakter.';
        }

        // JABATAN
        if (
            mb_strlen($data['position']) < 2
            || mb_strlen($data['position']) > 100
        ) {
            $errors[] = 'Jabatan harus 2–100 karakter.';
        }

        // BATAS PANJANG DATA OPSIONAL
        foreach ([
            'phone' => 30,
            'email' => 150,
            'department' => 100,
        ] as $field => $maxLength) {
            if (
                $data[$field] !== null
                && mb_strlen($data[$field]) > $maxLength
            ) {
                $errors[] = 'Kolom ' . $field
                    . ' maksimal ' . $maxLength . ' karakter.';
            }
        }

        // EMAIL
        if (
            $data['email'] !== null
            && !filter_var(
                $data['email'],
                FILTER_VALIDATE_EMAIL
            )
        ) {
            $errors[] = 'Format email tidak valid.';
        }

        // JENIS KELAMIN
        if (
            $data['gender'] !== null
            && !in_array(
                $data['gender'],
                ['male', 'female'],
                true
            )
        ) {
            $errors[] = 'Jenis kelamin tidak valid.';
        }

        // JENIS PEKERJAAN
        if (!in_array(
            $data['employment_type'],
            ['permanent', 'contract', 'intern'],
            true
        )) {
            $errors[] = 'Jenis pekerjaan tidak valid.';
        }

        // TANGGAL MASUK
        $date = \DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $data['join_date']
        );

        if (
            !$date
            || $date->format('Y-m-d') !== $data['join_date']
        ) {
            $errors[] = 'Tanggal masuk tidak valid.';
        }

        // GAJI POKOK
        $salary = (string) $data['basic_salary'];

        if (!preg_match(
            '/^\d{1,16}(?:\.\d{1,2})?$/',
            $salary
        )) {
            $errors[] = 'Gaji pokok harus berupa angka '
                . 'tidak negatif dengan maksimal '
                . 'dua angka desimal.';
        }

        // AKUN LOGIN OPSIONAL
        if ($data['user_id'] !== null) {
            $userId = filter_var(
                $data['user_id'],
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => 1
                    ]
                ]
            );

            if ($userId === false) {
                $errors[] = 'Akun login tidak valid.';
            } else {
                $account = $db->table('users')
                    ->select('id, status')
                    ->where('id', $userId)
                    ->where('company_id', $companyId)
                    ->get()
                    ->getRowArray();

                if (!$account) {
                    $errors[] = 'Akun login tidak ditemukan.';
                } else {
                    $existingEmployee = $excludeId !== null
                        ? $this->findEmployee($excludeId)
                        : null;

                    $isCurrentAccount = (
                        $existingEmployee !== null
                        && (int) ($existingEmployee['user_id'] ?? 0)
                            === (int) $userId
                    );

                    if (
                        $account['status'] !== 'active'
                        && !$isCurrentAccount
                    ) {
                        $errors[] = 'Akun login yang dipilih '
                            . 'sedang tidak aktif.';
                    }
                }

                $assignedQuery = $db->table('employees')
                    ->where('company_id', $companyId)
                    ->where('user_id', $userId);

                if ($excludeId !== null) {
                    $assignedQuery->where('id !=', $excludeId);
                }

                if ($assignedQuery->countAllResults() > 0) {
                    $errors[] = 'Akun login sudah digunakan '
                        . 'oleh karyawan lain.';
                }
            }
        }

        return $errors;
    }

    // ==========================================
    // REDIRECT JIKA VALIDASI GAGAL
    // ==========================================

    private function backWithErrors(
        array $errors,
        string $path
    ) {
        return redirect()
            ->to(site_url($path))
            ->withInput()
            ->with('errors', $errors);
    }

    // ==========================================
    // HALAMAN DAFTAR KARYAWAN
    // ==========================================

    public function index()
    {
        $db = $this->db();
        $companyId = Tenant::id();

        $employees = $db->table('employees e')
            ->select('e.*, u.username')
            ->join(
                'users u',
                'u.id = e.user_id AND u.company_id = e.company_id',
                'left'
            )
            ->where('e.company_id', $companyId)
            ->orderBy('e.id', 'DESC')
            ->get()
            ->getResultArray();

        $totalEmployees = count($employees);

        $activeEmployees = 0;

        foreach ($employees as $employee) {
            if ($employee['status'] === 'active') {
                $activeEmployees++;
            }
        }

        return view('employees/index', [
            'title' => 'Employees Management',
            'employees' => $employees,
            'totalEmployees' => $totalEmployees,
            'activeEmployees' => $activeEmployees,
        ]);
    }

    // ==========================================
    // FORM TAMBAH KARYAWAN
    // ==========================================

    public function create()
    {
        return view('employees/form', [
            'title' => 'Tambah Karyawan',
            'mode' => 'create',
            'employee' => [],
            'users' => $this->availableUsers(),
        ]);
    }

    // ==========================================
    // SIMPAN KARYAWAN BARU
    // ==========================================

    public function store()
    {
        $data = $this->formData();

        $errors = $this->validateEmployeeData($data);

        if (!empty($errors)) {
            return $this->backWithErrors(
                $errors,
                'employees/create'
            );
        }

        // Konversi data sebelum masuk database.
        $data['user_id'] = $data['user_id'] === null
            ? null
            : (int) $data['user_id'];

        $data['basic_salary'] = number_format(
            (float) $data['basic_salary'],
            2,
            '.',
            ''
        );

        $now = date('Y-m-d H:i:s');

        $data['company_id'] = Tenant::id();
        $data['status'] = 'active';
        $data['created_at'] = $now;
        $data['updated_at'] = $now;

        try {
            $success = $this->db()
                ->table('employees')
                ->insert($data);

            if (!$success) {
                throw new \RuntimeException(
                    'Gagal menyimpan karyawan.'
                );
            }
        } catch (\Throwable $e) {
            log_message(
                'error',
                'Employees Store: ' . $e->getMessage()
            );

            return $this->backWithErrors(
                [
                    'Gagal menyimpan data karyawan. '
                    . 'Periksa kode karyawan dan akun login.'
                ],
                'employees/create'
            );
        }

        return redirect()
            ->to(site_url('employees'))
            ->with(
                'success',
                'Karyawan berhasil ditambahkan.'
            );
    }

    // ==========================================
    // FORM EDIT KARYAWAN
    // ==========================================

    public function edit(int $id)
    {
        $employee = $this->findEmployee($id);

        if (!$employee) {
            return redirect()
                ->to(site_url('employees'))
                ->with(
                    'error',
                    'Karyawan tidak ditemukan.'
                );
        }

        $users = $this->availableUsers($id);

        // Tetap tampilkan akun yang sedang dipakai
        // oleh karyawan ini, walaupun telah nonaktif.
        if ($employee['user_id'] !== null) {
            $accountFound = false;

            foreach ($users as $user) {
                if (
                    (int) $user['id']
                    === (int) $employee['user_id']
                ) {
                    $accountFound = true;
                    break;
                }
            }

            if (!$accountFound) {
                $account = $this->db()
                    ->table('users')
                    ->select('id, full_name, username, status')
                    ->where('id', $employee['user_id'])
                    ->where('company_id', Tenant::id())
                    ->get()
                    ->getRowArray();

                if ($account) {
                    $users[] = $account;
                }
            }
        }

        return view('employees/form', [
            'title' => 'Edit Karyawan',
            'mode' => 'edit',
            'employee' => $employee,
            'users' => $users,
        ]);
    }

    // ==========================================
    // UPDATE DATA KARYAWAN
    // ==========================================

    public function update(int $id)
    {
        $employee = $this->findEmployee($id);

        if (!$employee) {
            return redirect()
                ->to(site_url('employees'))
                ->with(
                    'error',
                    'Karyawan tidak ditemukan.'
                );
        }

        $data = $this->formData();

        $errors = $this->validateEmployeeData(
            $data,
            $id
        );

        if (!empty($errors)) {
            return $this->backWithErrors(
                $errors,
                'employees/edit/' . $id
            );
        }

        $data['user_id'] = $data['user_id'] === null
            ? null
            : (int) $data['user_id'];

        $data['basic_salary'] = number_format(
            (float) $data['basic_salary'],
            2,
            '.',
            ''
        );

        $data['updated_at'] = date('Y-m-d H:i:s');

        // Pastikan company_id tidak pernah diubah melalui form.
        unset($data['company_id']);

        try {
            $success = $this->db()
                ->table('employees')
                ->where('id', $id)
                ->where('company_id', Tenant::id())
                ->update($data);

            if (!$success) {
                throw new \RuntimeException(
                    'Gagal memperbarui data karyawan.'
                );
            }
        } catch (\Throwable $e) {
            log_message(
                'error',
                'Employees Update: ' . $e->getMessage()
            );

            return $this->backWithErrors(
                [
                    'Gagal memperbarui data karyawan.'
                ],
                'employees/edit/' . $id
            );
        }

        return redirect()
            ->to(site_url('employees'))
            ->with(
                'success',
                'Data karyawan berhasil diperbarui.'
            );
    }

    // ==========================================
    // AKTIFKAN / NONAKTIFKAN KARYAWAN
    // ==========================================

    public function toggleStatus(int $id)
    {
        $employee = $this->findEmployee($id);

        if (!$employee) {
            return redirect()
                ->to(site_url('employees'))
                ->with(
                    'error',
                    'Karyawan tidak ditemukan.'
                );
        }

        $newStatus = $employee['status'] === 'active'
            ? 'inactive'
            : 'active';

        try {
            $success = $this->db()
                ->table('employees')
                ->where('id', $id)
                ->where('company_id', Tenant::id())
                ->update([
                    'status' => $newStatus,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            if (!$success) {
                throw new \RuntimeException(
                    'Gagal memperbarui status.'
                );
            }
        } catch (\Throwable $e) {
            log_message(
                'error',
                'Employees Status: ' . $e->getMessage()
            );

            return redirect()
                ->to(site_url('employees'))
                ->with(
                    'error',
                    'Gagal mengubah status karyawan.'
                );
        }

        $label = $newStatus === 'active'
            ? 'diaktifkan'
            : 'dinonaktifkan';

        return redirect()
            ->to(site_url('employees'))
            ->with(
                'success',
                'Karyawan berhasil ' . $label . '.'
            );
    }
}
