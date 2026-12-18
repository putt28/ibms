<?php

namespace App\Controllers;

use App\Libraries\Tenant;

class EmployeeAttendance extends BaseController
{
    private function db()
    {
        return \Config\Database::connect();
    }

    private function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable(
            'now',
            new \DateTimeZone('Asia/Jakarta')
        );
    }

    private function employee(): ?array
    {
        return $this->db()
            ->table('employees')
            ->select('id, employee_code, full_name, position')
            ->where('company_id', Tenant::id())
            ->where('user_id', (int) session()->get('user_id'))
            ->where('status', 'active')
            ->get()
            ->getRowArray();
    }

    private function allowed(): bool
    {
        // permission my_attendance.view/create is enforced by the route filter;
        // data access is limited to the employee record linked to this user.
        return true;
    }

    private function payrollLocked(
        int $employeeId,
        string $date
    ): bool {
        return $this->db()
            ->table('payrolls')
            ->where('company_id', Tenant::id())
            ->where('employee_id', $employeeId)
            ->where('payroll_month', (int) substr($date, 5, 2))
            ->where('payroll_year', (int) substr($date, 0, 4))
            ->where('status', 'finalized')
            ->countAllResults() > 0;
    }

    public function index()
    {
        if (!$this->allowed()) {
            return redirect()->to(site_url('dashboard'))
                ->with('error', 'Akses hanya untuk Karyawan.');
        }

        $employee = $this->employee();

        if (!$employee) {
            return redirect()->to(site_url('dashboard'))
                ->with(
                    'error',
                    'Akun belum terhubung dengan karyawan aktif.'
                );
        }

        $today = $this->now()->format('Y-m-d');

        $todayAttendance = $this->db()
            ->table('attendances')
            ->where('company_id', Tenant::id())
            ->where('employee_id', $employee['id'])
            ->where('attendance_date', $today)
            ->get()
            ->getRowArray();

        $history = $this->db()
            ->table('attendances')
            ->where('company_id', Tenant::id())
            ->where('employee_id', $employee['id'])
            ->orderBy('attendance_date', 'DESC')
            ->limit(30)
            ->get()
            ->getResultArray();

        return view('attendance/employee', [
            'employee' => $employee,
            'today' => $today,
            'attendance' => $todayAttendance,
            'history' => $history,
            'locked' => $this->payrollLocked(
                (int) $employee['id'],
                $today
            ),
        ]);
    }

    public function checkIn()
    {
        if (!$this->allowed()) {
            return redirect()->to(site_url('dashboard'))
                ->with('error', 'Akses ditolak.');
        }

        $employee = $this->employee();

        if (!$employee) {
            return redirect()->to(site_url('dashboard'))
                ->with('error', 'Data karyawan tidak ditemukan.');
        }

        $now = $this->now();
        $today = $now->format('Y-m-d');
        $employeeId = (int) $employee['id'];

        if ($this->payrollLocked($employeeId, $today)) {
            return redirect()->to(site_url('attendance/me'))
                ->with('error', 'Payroll periode ini sudah Final.');
        }

        $db = $this->db();

        $existing = $db->table('attendances')
            ->where('company_id', Tenant::id())
            ->where('employee_id', $employeeId)
            ->where('attendance_date', $today)
            ->get()
            ->getRowArray();

        if ($existing) {
            return redirect()->to(site_url('attendance/me'))
                ->with(
                    'error',
                    'Absensi hari ini sudah tercatat. '
                    . 'Hubungi Admin HRD jika perlu koreksi.'
                );
        }

        try {
            $db->table('attendances')->insert([
                'company_id' => Tenant::id(),
                'employee_id' => $employeeId,
                'attendance_date' => $today,
                'check_in' => $now->format('H:i:s'),
                'check_out' => null,
                'status' => 'present',
                'notes' => 'Absensi mandiri karyawan',
                'created_by' => session()->get('user_id'),
                'updated_by' => session()->get('user_id'),
                'created_at' => $now->format('Y-m-d H:i:s'),
                'updated_at' => $now->format('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message(
                'error',
                'Self check-in: ' . $e->getMessage()
            );

            return redirect()->to(site_url('attendance/me'))
                ->with(
                    'error',
                    'Absen masuk gagal. '
                    . 'Periksa apakah absensi sudah tercatat.'
                );
        }

        return redirect()->to(site_url('attendance/me'))
            ->with('success', 'Absen masuk berhasil!');
    }

    public function checkOut()
    {
        if (!$this->allowed()) {
            return redirect()->to(site_url('dashboard'))
                ->with('error', 'Akses ditolak.');
        }

        $employee = $this->employee();

        if (!$employee) {
            return redirect()->to(site_url('dashboard'))
                ->with('error', 'Data karyawan tidak ditemukan.');
        }

        $now = $this->now();
        $today = $now->format('Y-m-d');
        $employeeId = (int) $employee['id'];

        if ($this->payrollLocked($employeeId, $today)) {
            return redirect()->to(site_url('attendance/me'))
                ->with('error', 'Payroll periode ini sudah Final.');
        }

        $db = $this->db();

        $attendance = $db->table('attendances')
            ->where('company_id', Tenant::id())
            ->where('employee_id', $employeeId)
            ->where('attendance_date', $today)
            ->get()
            ->getRowArray();

        if (
            !$attendance
            || $attendance['status'] !== 'present'
            || empty($attendance['check_in'])
        ) {
            return redirect()->to(site_url('attendance/me'))
                ->with(
                    'error',
                    'Lakukan absen masuk terlebih dahulu.'
                );
        }

        if (!empty($attendance['check_out'])) {
            return redirect()->to(site_url('attendance/me'))
                ->with('error', 'Absen pulang sudah dilakukan.');
        }

        if ($now->format('H:i:s') <= $attendance['check_in']) {
            return redirect()->to(site_url('attendance/me'))
                ->with(
                    'error',
                    'Jam pulang harus setelah jam masuk.'
                );
        }

        $updated = $db->table('attendances')
            ->where('id', $attendance['id'])
            ->where('company_id', Tenant::id())
            ->where('employee_id', $employeeId)
            ->where('status', 'present')
            ->where('check_out IS NULL', null, false)
            ->update([
                'check_out' => $now->format('H:i:s'),
                'updated_by' => session()->get('user_id'),
                'updated_at' => $now->format('Y-m-d H:i:s'),
            ]);

        if (!$updated || $db->affectedRows() !== 1) {
            return redirect()->to(site_url('attendance/me'))
                ->with('error', 'Absen pulang gagal atau sudah tercatat.');
        }

        return redirect()->to(site_url('attendance/me'))
            ->with('success', 'Absen pulang berhasil!');
    }
}
