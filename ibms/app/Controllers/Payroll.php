<?php

namespace App\Controllers;

use App\Libraries\Tenant;

class Payroll extends BaseController
{
    private function db()
    {
        return \Config\Database::connect();
    }

    private function isPayrollAdmin(): bool
    {
        // payroll.* permissions are enforced by the route filter
        return true;
    }

    private function requireAdmin()
    {
        return null;
    }

    private function period(): array
    {
        $month = (int) (
            $this->request->getGet('month') ?: date('n')
        );

        $year = (int) (
            $this->request->getGet('year') ?: date('Y')
        );

        return [$month, $year];
    }

    private function validPeriod(int $month, int $year): bool
    {
        return $month >= 1 && $month <= 12
            && $year >= 2000 && $year <= 2100;
    }

    private function getPayroll(int $id): ?array
    {
        return $this->db()
            ->table('payrolls p')
            ->select('
                p.*,
                e.employee_code,
                e.full_name,
                e.position,
                e.department,
                e.user_id
            ')
            ->join('employees e', 'e.id = p.employee_id AND e.company_id = p.company_id')
            ->where('p.id', $id)
            ->where('p.company_id', Tenant::id())
            ->get()
            ->getRowArray();
    }

    private function toMoney($value): ?string
    {
        $value = trim((string) $value);

        if (!preg_match('/^\d{1,16}(?:\.\d{1,2})?$/', $value)) {
            return null;
        }

        $amount = (float) $value;

        if (!is_finite($amount) || $amount < 0) {
            return null;
        }

        return number_format($amount, 2, '.', '');
    }

    // ========================================
    // DAFTAR PAYROLL
    // ========================================
    public function index()
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        [$month, $year] = $this->period();

        if (!$this->validPeriod($month, $year)) {
            return redirect()->to(site_url('payroll'))
                ->with('error', 'Periode tidak valid.');
        }

        $db = $this->db();

        $payrolls = $db->table('payrolls p')
            ->select('
                p.*,
                e.employee_code,
                e.full_name,
                e.position
            ')
            ->join('employees e', 'e.id = p.employee_id AND e.company_id = p.company_id')
            ->where('p.company_id', Tenant::id())
            ->where('p.payroll_month', $month)
            ->where('p.payroll_year', $year)
            ->orderBy('e.full_name', 'ASC')
            ->get()
            ->getResultArray();

        $stats = [
            'total' => count($payrolls),
            'draft' => 0,
            'finalized' => 0,
            'total_net' => 0,
        ];

        foreach ($payrolls as $payroll) {
            $stats[$payroll['status']]++;
            $stats['total_net'] += (float) $payroll['net_salary'];
        }

        return view('payroll/index', [
            'title' => 'Payroll Management',
            'payrolls' => $payrolls,
            'stats' => $stats,
            'month' => $month,
            'year' => $year,
        ]);
    }

    // ========================================
    // GENERATE DRAFT GAJI BULANAN
    // ========================================
    public function generate()
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $month = (int) $this->request->getPost('month');
        $year = (int) $this->request->getPost('year');

        if (!$this->validPeriod($month, $year)) {
            return redirect()->to(site_url('payroll'))
                ->with('error', 'Periode tidak valid.');
        }

        $url = site_url('payroll') . '?' .
            http_build_query([
                'month' => $month,
                'year' => $year,
            ]);

        $start = sprintf('%04d-%02d-01', $year, $month);
        $end = date('Y-m-t', strtotime($start));

        $db = $this->db();

        try {
            $employees = $db->table('employees')
                ->select('id, basic_salary')
                ->where('company_id', Tenant::id())
                ->where('status', 'active')
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();

            $db->transException(true);
            $db->transBegin();

            $created = 0;
            $now = date('Y-m-d H:i:s');

            foreach ($employees as $employee) {
                $employeeId = (int) $employee['id'];

                // Jangan menimpa draft atau payroll final.
                $existing = $db->table('payrolls')
                    ->where('company_id', Tenant::id())
                    ->where('employee_id', $employeeId)
                    ->where('payroll_month', $month)
                    ->where('payroll_year', $year)
                    ->countAllResults();

                if ($existing > 0) {
                    continue;
                }

                $attendanceRows = $db->table('attendances')
                    ->select('status, COUNT(*) AS total', false)
                    ->where('company_id', Tenant::id())
                    ->where('employee_id', $employeeId)
                    ->where('attendance_date >=', $start)
                    ->where('attendance_date <=', $end)
                    ->groupBy('status')
                    ->get()
                    ->getResultArray();

                $counts = [
                    'present' => 0,
                    'leave' => 0,
                    'sick' => 0,
                    'absent' => 0,
                ];

                foreach ($attendanceRows as $row) {
                    if (isset($counts[$row['status']])) {
                        $counts[$row['status']] =
                            (int) $row['total'];
                    }
                }

                $salary = (float) $employee['basic_salary'];

                $inserted = $db->table('payrolls')->insert([
                    'company_id' => Tenant::id(),
                    'employee_id' => $employeeId,
                    'payroll_month' => $month,
                    'payroll_year' => $year,
                    'basic_salary' => $salary,
                    'allowance' => 0,
                    'deduction' => 0,
                    'net_salary' => $salary,
                    'present_days' => $counts['present'],
                    'leave_days' => $counts['leave'],
                    'sick_days' => $counts['sick'],
                    'absent_days' => $counts['absent'],
                    'status' => 'draft',
                    'created_by' => session()->get('user_id'),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                if (!$inserted) {
                    throw new \RuntimeException(
                        'Gagal membuat draft payroll.'
                    );
                }

                $created++;
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi payroll gagal.'
                );
            }

            $db->transCommit();

            return redirect()->to($url)
                ->with(
                    'success',
                    $created . ' draft payroll berhasil dibuat.'
                );

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Generate payroll: ' . $e->getMessage()
            );

            return redirect()->to($url)
                ->with(
                    'error',
                    'Gagal membuat payroll. Periksa log aplikasi.'
                );
        }
    }

    // ========================================
    // FORM EDIT DRAFT
    // ========================================
    public function edit(int $id)
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $payroll = $this->getPayroll($id);

        if (!$payroll) {
            return redirect()->to(site_url('payroll'))
                ->with('error', 'Payroll tidak ditemukan.');
        }

        if ($payroll['status'] !== 'draft') {
            return redirect()->to(
                site_url('payroll/slip/' . $id)
            )->with('error', 'Payroll sudah final.');
        }

        return view('payroll/edit', [
            'title' => 'Edit Draft Payroll',
            'payroll' => $payroll,
        ]);
    }

    // ========================================
    // UPDATE TUNJANGAN / POTONGAN
    // ========================================
    public function update(int $id)
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $allowance = $this->toMoney(
            $this->request->getPost('allowance')
        );

        $deduction = $this->toMoney(
            $this->request->getPost('deduction')
        );

        if ($allowance === null || $deduction === null) {
            return redirect()
                ->to(site_url('payroll/edit/' . $id))
                ->with(
                    'error',
                    'Tunjangan dan potongan harus angka '
                    . 'tidak negatif, maksimal 2 desimal.'
                );
        }

        $db = $this->db();

        try {
            $db->transException(true);
            $db->transBegin();

            $payroll = $db->query(
                'SELECT * FROM payrolls
                 WHERE id = ? AND company_id = ?
                 FOR UPDATE',
                [$id, Tenant::id()]
            )->getRowArray();

            if (!$payroll || $payroll['status'] !== 'draft') {
                throw new \RuntimeException(
                    'Payroll tidak ditemukan atau sudah final.'
                );
            }

            $net = round(
                (float) $payroll['basic_salary']
                + (float) $allowance
                - (float) $deduction,
                2
            );

            if ($net < 0) {
                throw new \RuntimeException(
                    'Potongan tidak boleh membuat gaji bersih negatif.'
                );
            }

            $updated = $db->table('payrolls')
                ->where('id', $id)
                ->where('company_id', Tenant::id())
                ->where('status', 'draft')
                ->update([
                    'allowance' => $allowance,
                    'deduction' => $deduction,
                    'net_salary' => $net,
                    'notes' => trim((string)
                        $this->request->getPost('notes')
                    ) ?: null,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            if (!$updated || $db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal memperbarui payroll.'
                );
            }

            $db->transCommit();

            return redirect()
                ->to(site_url('payroll/edit/' . $id))
                ->with('success', 'Draft payroll diperbarui.');

        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()
                ->to(site_url('payroll/edit/' . $id))
                ->with('error', $e->getMessage());
        }
    }

    // ========================================
    // FINALISASI PAYROLL
    // ========================================
    public function finalize(int $id)
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $db = $this->db();

        try {
            $db->transException(true);
            $db->transBegin();

            $payroll = $db->query(
                'SELECT id, status FROM payrolls
                 WHERE id = ? AND company_id = ?
                 FOR UPDATE',
                [$id, Tenant::id()]
            )->getRowArray();

            if (!$payroll || $payroll['status'] !== 'draft') {
                throw new \RuntimeException(
                    'Payroll tidak ditemukan atau sudah final.'
                );
            }

            $updated = $db->table('payrolls')
                ->where('id', $id)
                ->where('company_id', Tenant::id())
                ->where('status', 'draft')
                ->update([
                    'status' => 'finalized',
                    'finalized_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            if (
                !$updated
                || $db->affectedRows() !== 1
                || $db->transStatus() === false
            ) {
                throw new \RuntimeException(
                    'Finalisasi payroll gagal.'
                );
            }

            $db->transCommit();

            return redirect()
                ->to(site_url('payroll/slip/' . $id))
                ->with('success', 'Payroll berhasil difinalisasi.');

        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()
                ->to(site_url('payroll'))
                ->with('error', $e->getMessage());
        }
    }

    // ========================================
    // SLIP UNTUK OWNER / HRD
    // ========================================
    public function slip(int $id)
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $payroll = $this->getPayroll($id);

        if (!$payroll) {
            return redirect()->to(site_url('payroll'))
                ->with('error', 'Slip tidak ditemukan.');
        }

        return view('payroll/slip', [
            'payroll' => $payroll,
            'backUrl' => site_url('payroll'),
        ]);
    }

    // ========================================
    // DAFTAR SLIP PRIBADI KARYAWAN
    // ========================================
    public function myPayslips()
    {
        $userId = (int) session()->get('user_id');

        $payrolls = $this->db()
            ->table('payrolls p')
            ->select('
                p.id, p.payroll_month, p.payroll_year,
                p.net_salary, p.finalized_at
            ')
            ->join('employees e', 'e.id = p.employee_id AND e.company_id = p.company_id')
            ->where('p.company_id', Tenant::id())
            ->where('e.user_id', $userId)
            ->where('p.status', 'finalized')
            ->orderBy('p.payroll_year', 'DESC')
            ->orderBy('p.payroll_month', 'DESC')
            ->get()
            ->getResultArray();

        return view('payroll/my_payslips', [
            'payrolls' => $payrolls,
        ]);
    }

    // ========================================
    // DETAIL SLIP PRIBADI
    // ========================================
    public function mySlip(int $id)
    {
        $payroll = $this->getPayroll($id);

        if (
            !$payroll
            || $payroll['status'] !== 'finalized'
            || (int) $payroll['user_id']
                !== (int) session()->get('user_id')
        ) {
            return redirect()
                ->to(site_url('payslip'))
                ->with('error', 'Slip tidak ditemukan.');
        }

        return view('payroll/slip', [
            'payroll' => $payroll,
            'backUrl' => site_url('payslip'),
        ]);
    }

    // ========================================
    // EXPORT LAPORAN GAJI KE CSV
    // ========================================
    public function export()
    {
        if (!$this->isPayrollAdmin()) {
            return redirect()
                ->to(site_url('dashboard'))
                ->with('error', 'Akses ditolak.');
        }

        $month = (int) (
            $this->request->getGet('month') ?: date('n')
        );

        $year = (int) (
            $this->request->getGet('year') ?: date('Y')
        );

        if (!$this->validPeriod($month, $year)) {
            return redirect()
                ->to(site_url('payroll'))
                ->with('error', 'Periode tidak valid.');
        }

        $db = $this->db();

        $rows = $db->table('payrolls p')
            ->select('
                e.employee_code,
                e.full_name,
                e.position,
                e.department,
                p.basic_salary,
                p.allowance,
                p.deduction,
                p.net_salary,
                p.present_days,
                p.leave_days,
                p.sick_days,
                p.absent_days
            ')
            ->join(
                'employees e',
                'e.id = p.employee_id AND e.company_id = p.company_id'
            )
            ->where('p.company_id', Tenant::id())
            ->where('p.payroll_month', $month)
            ->where('p.payroll_year', $year)
            ->where('p.status', 'finalized')
            ->orderBy('e.full_name', 'ASC')
            ->get()
            ->getResultArray();

        $stream = fopen('php://temp', 'w+');

        if ($stream === false) {
            return redirect()
                ->to(site_url('payroll'))
                ->with('error', 'Gagal membuat laporan.');
        }

        // Membantu Excel membaca karakter UTF-8.
        fwrite($stream, "\xEF\xBB\xBF");

        fputcsv($stream, [
            'Kode Karyawan',
            'Nama Karyawan',
            'Jabatan',
            'Departemen',
            'Gaji Pokok',
            'Tunjangan',
            'Potongan',
            'Gaji Bersih',
            'Hadir',
            'Izin',
            'Sakit',
            'Alpa'
        ]);

        // Mencegah nama atau teks menjadi rumus Excel.
        $safeText = static function ($value): string {
            $value = (string) ($value ?? '');

            if (preg_match('/^[\s\x00-\x1F]*[=+\-@]/u', $value)) {
                return "'" . $value;
            }

            return $value;
        };

        foreach ($rows as $row) {
            fputcsv($stream, [
                $safeText($row['employee_code']),
                $safeText($row['full_name']),
                $safeText($row['position']),
                $safeText($row['department']),
                $row['basic_salary'],
                $row['allowance'],
                $row['deduction'],
                $row['net_salary'],
                $row['present_days'],
                $row['leave_days'],
                $row['sick_days'],
                $row['absent_days']
            ]);
        }

        rewind($stream);

        $csv = stream_get_contents($stream);

        fclose($stream);

        if ($csv === false) {
            return redirect()
                ->to(site_url('payroll'))
                ->with('error', 'Gagal membaca laporan CSV.');
        }

        $filename = sprintf(
            'laporan_payroll_%04d_%02d.csv',
            $year,
            $month
        );

        return $this->response
            ->setHeader(
                'Content-Type',
                'text/csv; charset=UTF-8'
            )
            ->setHeader(
                'Content-Disposition',
                'attachment; filename="' . $filename . '"'
            )
            ->setBody($csv);
    }

}
