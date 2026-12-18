<?php

namespace App\Controllers;

use App\Libraries\Tenant;

class Attendance extends BaseController

{

    private function isAdmin(): bool
    {
        // attendance.* permissions are enforced by the route filter
        return true;
    }

    private function db()

    {

        return \Config\Database::connect();

    }

    private function validDate(string $value): bool

    {

        $date = \DateTimeImmutable::createFromFormat(

            '!Y-m-d',

            $value

        );

        return $date !== false

            && $date->format('Y-m-d') === $value;

    }

    private function validTime(?string $value): bool
    {
        if ($value === null) {
            return true;
        }

        return preg_match(
            '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
            $value
        ) === 1;
    }

    // ====================================

    // HALAMAN ATTENDANCE

    // ====================================

    public function index()

    {

    // Karyawan diarahkan ke Absensi Mandiri
// Hanya Owner / HRD boleh melihat halaman administrasi
$db = $this->db();

        $isAdmin = $this->isAdmin();

        $month = (int) (

            $this->request->getGet('month') ?: date('n')

        );

        $year = (int) (

            $this->request->getGet('year') ?: date('Y')

        );

        if (

            $month < 1 || $month > 12

            || $year < 2000 || $year > 2100

        ) {

            return redirect()

                ->to(site_url('attendance'))

                ->with('error', 'Periode tidak valid.');

        }

        $startDate = sprintf(

            '%04d-%02d-01',

            $year,

            $month

        );

        $endDate = date(

            'Y-m-t',

            strtotime($startDate)

        );

        $employeeQuery = $db->table('employees e')

            ->select('

                e.id,

                e.employee_code,

                e.full_name,

                e.position,

                e.status,

                e.user_id

            ')
            ->where('e.company_id', Tenant::id());

        if (!$isAdmin) {

            // Karyawan hanya melihat karyawan

            // yang terhubung dengan akun login sendiri.

            $employeeQuery->where(

                'e.user_id',

                (int) session()->get('user_id')

            );

        }

        $employees = $employeeQuery

            ->orderBy('e.full_name', 'ASC')

            ->get()

            ->getResultArray();

        $attendanceQuery = $db->table('attendances a')

            ->select('

                a.id,

                a.employee_id,

                a.attendance_date,

                a.check_in,

                a.check_out,

                a.status,

                a.notes,

                e.employee_code,

                e.full_name,

                e.position

            ')

            ->join('employees e', 'e.id = a.employee_id AND e.company_id = a.company_id')
            ->where('a.company_id', Tenant::id())

            ->where(

                'a.attendance_date >=',

                $startDate

            )

            ->where(

                'a.attendance_date <=',

                $endDate

            );

        if (!$isAdmin) {

            $attendanceQuery->where(

                'e.user_id',

                (int) session()->get('user_id')

            );

        }

        $attendances = $attendanceQuery

            ->orderBy('a.attendance_date', 'DESC')

            ->orderBy('e.full_name', 'ASC')

            ->get()

            ->getResultArray();

        $summary = [];

        foreach ($employees as $employee) {

            $employeeId = (int) $employee['id'];

            $summary[$employeeId] = [

                'employee_code' => $employee['employee_code'],

                'full_name' => $employee['full_name'],

                'present' => 0,

                'leave' => 0,

                'sick' => 0,

                'absent' => 0,

            ];

        }

        $totals = [

            'present' => 0,

            'leave' => 0,

            'sick' => 0,

            'absent' => 0,

        ];

        foreach ($attendances as $attendance) {

            $employeeId = (int) $attendance['employee_id'];

            $status = $attendance['status'];

            if (isset($totals[$status])) {

                $totals[$status]++;

            }

            if (

                isset($summary[$employeeId])

                && isset($summary[$employeeId][$status])

            ) {

                $summary[$employeeId][$status]++;

            }

        }

        return view('attendance/index', [

            'title' => 'Attendance Management',

            'isAdmin' => $isAdmin,

            'employees' => $employees,

            'attendances' => $attendances,

            'summary' => $summary,

            'totals' => $totals,

            'month' => $month,

            'year' => $year,

            'startDate' => $startDate,

            'endDate' => $endDate,

        ]);

    }

    // ====================================

    // SIMPAN / PERBARUI ABSENSI

    // ====================================

    public function store()

    {

        if (!$this->isAdmin()) {

            return redirect()

                ->to(site_url('attendance'))

                ->with(

                    'error',

                    'Hanya Owner atau Admin HRD '

                    . 'yang boleh mencatat absensi.'

                );

        }

        $employeeId = filter_var(

            $this->request->getPost('employee_id'),

            FILTER_VALIDATE_INT,

            ['options' => ['min_range' => 1]]

        );

        $attendanceDate = trim(

            (string) $this->request->getPost('attendance_date')

        );

        $status = trim(

            (string) $this->request->getPost('status')

        );

        $checkIn = trim(

            (string) $this->request->getPost('check_in')

        );

        $checkOut = trim(

            (string) $this->request->getPost('check_out')

        );

        $notes = trim(

            (string) $this->request->getPost('notes')

        );

        $errors = [];

        if ($employeeId === false || $employeeId === null) {

            $errors[] = 'Pilih karyawan yang valid.';

        }

        if (!$this->validDate($attendanceDate)) {

            $errors[] = 'Tanggal absensi tidak valid.';

        }

        if (!in_array(

            $status,

            ['present', 'leave', 'sick', 'absent'],

            true

        )) {

            $errors[] = 'Status absensi tidak valid.';

        }

        if ($status === 'present') {

            if ($checkIn === '') {

                $errors[] = 'Jam masuk wajib diisi untuk status hadir.';

            }

            if (

                !$this->validTime(

                    $checkIn === '' ? null : $checkIn

                )

                || !$this->validTime(

                    $checkOut === '' ? null : $checkOut

                )

            ) {

                $errors[] = 'Format jam harus HH:MM.';

            }

            if (

                $checkOut !== ''

                && $checkIn !== ''

                && $checkOut < $checkIn

            ) {

                $errors[] = 'Jam pulang tidak boleh '

                    . 'lebih awal dari jam masuk.';

            }

        } else {

            // Status izin/sakit/alpa tidak memakai jam kerja.

            $checkIn = '';

            $checkOut = '';

        }

        if (mb_strlen($notes) > 2000) {

            $errors[] = 'Catatan maksimal 2000 karakter.';

        }

       $db = $this->db();

        $employee = null;

        if ($employeeId !== false && $employeeId !== null) {

            $employee = $db->table('employees')

                ->where('company_id', Tenant::id())
                ->where('id', $employeeId)

                ->get()

                ->getRowArray();

            if (!$employee) {

                $errors[] = 'Karyawan tidak ditemukan.';

            }

        }

       if ($employee === null && !$errors) {

            $errors[] = 'Data karyawan tidak ditemukan.';

        }

        if ($errors) {

            return redirect()

                ->back()

                ->withInput()

                ->with('errors', $errors);

        }

        $finalPayroll = $db->table('payrolls')

            ->where('company_id', Tenant::id())
            ->where('employee_id', $employeeId)

            ->where(

                'payroll_month',

                (int) substr($attendanceDate, 5, 2)

            )

            ->where(

                'payroll_year',

                (int) substr($attendanceDate, 0, 4)

            )

            ->where('status', 'finalized')

            ->countAllResults();

        if ($finalPayroll > 0) {

            return redirect()

                ->to(site_url('attendance'))

                ->with(

                    'error',

                    'Absensi tidak bisa diubah karena payroll sudah final.'

                );

        }

        $now = date('Y-m-d H:i:s');

        $userId = (int) session()->get('user_id');

        $data = [

            'check_in' => $checkIn === ''

                ? null : $checkIn . ':00',

            'check_out' => $checkOut === ''

                ? null : $checkOut . ':00',

            'status' => $status,

            'notes' => $notes === '' ? null : $notes,

            'updated_by' => $userId,

            'updated_at' => $now,

        ];

        try {

            $existing = $db->table('attendances')

                ->select('id')

                ->where('company_id', Tenant::id())
                ->where('employee_id', $employeeId)

                ->where('attendance_date', $attendanceDate)

                ->get()

                ->getRowArray();

            if ($existing) {

                $success = $db->table('attendances')

                    ->where('id', $existing['id'])
                        ->where('company_id', Tenant::id())

                    ->update($data);

                $message = 'Absensi berhasil diperbarui.';

            } else {

                if ($employee['status'] !== 'active') {

                    throw new \RuntimeException(

                        'Karyawan nonaktif tidak dapat '

                        . 'dibuatkan absensi baru.'

                    );

                }

                $data['employee_id'] = $employeeId;

                $data['attendance_date'] = $attendanceDate;

                $data['company_id'] = Tenant::id();
                $data['created_by'] = $userId;

                $data['created_at'] = $now;

                $success = $db->table('attendances')

                    ->insert($data);

                $message = 'Absensi berhasil disimpan.';

            }

            if (!$success) {

                throw new \RuntimeException(

                    'Penyimpanan absensi gagal.'

                );

            }

            return redirect()

                ->to(site_url('attendance') . '?'

                    . http_build_query([

                        'month' => (int) substr($attendanceDate, 5, 2),

                        'year' => (int) substr($attendanceDate, 0, 4),

                    ]))

                ->with('success', $message);

        } catch (\Throwable $e) {

            log_message(

                'error',

                'Attendance Store: ' . $e->getMessage()

            );

            return redirect()

                ->back()

                ->withInput()

                ->with(

                    'error',

                    'Gagal menyimpan absensi. '

                    . 'Periksa data atau kemungkinan '

                    . 'absensi sudah tercatat.'

                );

        }

    }

    // ====================================

    // HAPUS CATATAN ABSENSI

    // ====================================

    public function delete(int $id)

    {

        if (!$this->isAdmin()) {

            return redirect()

                ->to(site_url('attendance'))

                ->with('error', 'Akses ditolak.');

        }

        $db = $this->db();

        $attendance = $db->table('attendances')

            ->where('company_id', Tenant::id())
            ->where('id', $id)

            ->get()

            ->getRowArray();

        if (!$attendance) {

            return redirect()

                ->to(site_url('attendance'))

                ->with('error', 'Absensi tidak ditemukan.');

        }

        $finalPayroll = $db->table('payrolls')

            ->where('company_id', Tenant::id())
            ->where('employee_id', $attendance['employee_id'])

            ->where(

                'payroll_month',

                (int) substr($attendance['attendance_date'], 5, 2)

            )

            ->where(

                'payroll_year',

                (int) substr($attendance['attendance_date'], 0, 4)

            )

            ->where('status', 'finalized')

            ->countAllResults();

        if ($finalPayroll > 0) {

            return redirect()

                ->to(site_url('attendance'))

                ->with(

                    'error',

                    'Absensi tidak dapat dihapus karena payroll sudah final.'

                );

        }

        try {

            $success = $db->table('attendances')

                ->where('id', $id)
                ->where('company_id', Tenant::id())
                ->delete();

            if (!$success) {

                throw new \RuntimeException(

                    'Gagal menghapus absensi.'

                );

            }

        } catch (\Throwable $e) {

            log_message(

                'error',

                'Attendance Delete: ' . $e->getMessage()

            );

            return redirect()

                ->to(site_url('attendance'))

                ->with(

                    'error',

                    'Absensi tidak dapat dihapus.'

                );

        }

        return redirect()

            ->to(site_url('attendance') . '?'

                . http_build_query([

                    'month' => (int) substr(

                        $attendance['attendance_date'],

                        5,

                        2

                    ),

                    'year' => (int) substr(

                        $attendance['attendance_date'],

                        0,

                        4

                    ),

                ]))

            ->with('success', 'Catatan absensi berhasil dihapus.');

    }

    // ==========================================

    // ABSENSI MASSAL BULANAN

    // ==========================================

    public function bulk()

    {

        if (!$this->isAdmin()) {

            return redirect()

                ->to(site_url('attendance'))

                ->with('error', 'Akses ditolak.');

        }

        $month = (int) (

            $this->request->getGet('month') ?: date('n')

        );

        $year = (int) (

            $this->request->getGet('year') ?: date('Y')

        );

        if ($month < 1 || $month > 12 ||

            $year < 2000 || $year > 2100) {

            return redirect()

                ->to(site_url('attendance/bulk'))

                ->with('error', 'Periode tidak valid.');

        }

        $db = $this->db();

        $start = sprintf('%04d-%02d-01', $year, $month);

        $end = date('Y-m-t', strtotime($start));

        // Kalender kerja dasar: Senin-Jumat.

        $dates = [];

        $cursor = new \DateTimeImmutable($start);

        $last = new \DateTimeImmutable($end);

        while ($cursor <= $last) {

            if ((int) $cursor->format('N') <= 5) {

                $dates[] = $cursor->format('Y-m-d');

            }

            $cursor = $cursor->modify('+1 day');

        }

        // Hanya karyawan aktif yang tampil.

        $employees = $db->table('employees')

            ->select('id, employee_code, full_name, position')

            ->where('company_id', Tenant::id())
            ->where('status', 'active')

            ->orderBy('full_name', 'ASC')

            ->get()

            ->getResultArray();

        $rows = $db->table('attendances')

            ->select('employee_id, attendance_date, status')

            ->where('company_id', Tenant::id())
            ->where('attendance_date >=', $start)

            ->where('attendance_date <=', $end)

            ->get()

            ->getResultArray();

        $records = [];

        foreach ($rows as $row) {

            $employeeId = (int) $row['employee_id'];

            $date = $row['attendance_date'];

            $records[$employeeId][$date] = $row['status'];

        }

        // Kunci payroll yang sudah final.

        $lockedRows = $db->table('payrolls')

            ->select('employee_id')

            ->where('company_id', Tenant::id())
            ->where('payroll_month', $month)

            ->where('payroll_year', $year)

            ->where('status', 'finalized')

            ->get()

            ->getResultArray();

        $lockedIds = array_map(

            'intval',

            array_column($lockedRows, 'employee_id')

        );

        return view('attendance/bulk', [

            'title' => 'Absensi Massal Bulanan',

            'employees' => $employees,

            'dates' => $dates,

            'records' => $records,

            'lockedIds' => $lockedIds,

            'month' => $month,

            'year' => $year,

        ]);

    }

    // ==========================================

    // SIMPAN ABSENSI MASSAL

    // ==========================================

    public function bulkSave()

    {

        if (!$this->isAdmin()) {

            return redirect()

                ->to(site_url('attendance'))

                ->with('error', 'Akses ditolak.');

        }

        $month = (int) $this->request->getPost('month');

        $year = (int) $this->request->getPost('year');

        if ($month < 1 || $month > 12 ||

            $year < 2000 || $year > 2100) {

            return redirect()

                ->to(site_url('attendance/bulk'))

                ->with('error', 'Periode tidak valid.');

        }

        $url = site_url('attendance/bulk') . '?'

            . http_build_query([

                'month' => $month,

                'year' => $year,

            ]);

        $json = (string) $this->request->getPost('changes');

        $changes = json_decode($json, true);

        if (!is_array($changes)) {

            return redirect()

                ->to($url)

                ->with('error', 'Format data absensi tidak valid.');

        }

        if (count($changes) === 0) {

            return redirect()

                ->to($url)

                ->with('error', 'Belum ada absensi yang diubah.');

        }

        if (count($changes) > 3000) {

            return redirect()

                ->to($url)

                ->with('error', 'Terlalu banyak perubahan sekaligus.');

        }

        $start = sprintf('%04d-%02d-01', $year, $month);

        $end = date('Y-m-t', strtotime($start));

        $today = date('Y-m-d');

        $db = $this->db();

        $validStatuses = [

            'present', 'leave', 'sick', 'absent', ''

        ];

        // Validasi semua input sebelum menulis database.

        $clean = [];

        $seen = [];

        foreach ($changes as $item) {

            if (!is_array($item)) {

                return redirect()->to($url)

                    ->with('error', 'Data perubahan tidak valid.');

            }

            $employeeId = filter_var(

                $item['employee_id'] ?? null,

                FILTER_VALIDATE_INT,

                ['options' => ['min_range' => 1]]

            );

            $date = (string) ($item['date'] ?? '');

            $status = (string) ($item['status'] ?? '');

            $dateObject = \DateTimeImmutable::createFromFormat(

                '!Y-m-d',

                $date

            );

            if (

                $employeeId === false ||

                $employeeId === null ||

                !$dateObject ||

                $dateObject->format('Y-m-d') !== $date ||

                $date < $start ||

                $date > $end ||

                $date > $today ||

                (int) $dateObject->format('N') > 5 ||

                !in_array($status, $validStatuses, true)

            ) {

                return redirect()->to($url)

                    ->with(

                        'error',

                        'Ada karyawan, tanggal, atau status yang tidak valid. '

                        . 'Tanggal mendatang dan akhir pekan tidak dapat '

                        . 'diisi melalui fitur ini.'

                    );

            }

            $key = $employeeId . ':' . $date;

            if (isset($seen[$key])) {

                return redirect()->to($url)

                    ->with('error', 'Ada data absensi duplikat.');

            }

            $seen[$key] = true;

            $clean[] = [

                'employee_id' => (int) $employeeId,

                'date' => $date,

                'status' => $status,

            ];

        }

        $employeeIds = array_values(array_unique(

            array_column($clean, 'employee_id')

        ));

        $employees = $db->table('employees')

            ->select('id')

            ->where('company_id', Tenant::id())
            ->where('status', 'active')

            ->whereIn('id', $employeeIds)

            ->get()

            ->getResultArray();

        $allowedIds = array_map(

            'intval',

            array_column($employees, 'id')

        );

        foreach ($employeeIds as $id) {

            if (!in_array((int) $id, $allowedIds, true)) {

                return redirect()->to($url)

                    ->with(

                        'error',

                        'Ada karyawan yang tidak aktif atau tidak ditemukan.'

                    );

            }

        }

        $transactionStarted = false;

        try {

            $db->transException(true);

            $db->transBegin();

            $transactionStarted = true;

            // Cegah perubahan absensi ketika payroll

            // untuk karyawan/periode ini sudah final.

            $locked = $db->table('payrolls')

                ->select('employee_id')

                ->where('company_id', Tenant::id())
                ->where('payroll_month', $month)

                ->where('payroll_year', $year)

                ->where('status', 'finalized')

                ->whereIn('employee_id', $employeeIds)

                ->get()

                ->getResultArray();

            $lockedIds = array_map(

                'intval',

                array_column($locked, 'employee_id')

            );

            foreach ($clean as $item) {

                if (in_array(

                    $item['employee_id'],

                    $lockedIds,

                    true

                )) {

                    throw new \RuntimeException(

                        'Absensi tidak dapat diubah karena '

                        . 'payroll karyawan pada periode ini sudah final.'

                    );

                }

            }

            $saved = 0;

            $deleted = 0;

            $now = date('Y-m-d H:i:s');

            $userId = (int) session()->get('user_id');

            foreach ($clean as $item) {

                $employeeId = $item['employee_id'];

                $date = $item['date'];

                $status = $item['status'];

                $existing = $db->table('attendances')

                    ->where('company_id', Tenant::id())
                ->where('employee_id', $employeeId)

                    ->where('attendance_date', $date)

                    ->get()

                    ->getRowArray();

                if ($status === '') {

                    // Kembali ke Belum Tercatat.

                    if ($existing) {

                        $db->table('attendances')

                            ->where('id', $existing['id'])

                            ->where('company_id', Tenant::id())

                            ->delete();

                        $deleted++;

                    }

                    continue;

                }

                // Status massal tidak boleh mengarang jam aktual.
                $attendanceData = [
                    'status' => $status,
                    'updated_by' => $userId,
                    'updated_at' => $now,
                ];

                if ($existing) {
                    // Biarkan jam aktual saat status tetap hadir.
                    if ($status !== 'present' || $existing['status'] !== 'present') {
                        $attendanceData['check_in'] = null;
                        $attendanceData['check_out'] = null;
                    }

                    $success = $db->table('attendances')
                        ->where('id', $existing['id'])
                        ->where('company_id', Tenant::id())
                        ->update($attendanceData);
                } else {
                    $attendanceData['company_id'] = Tenant::id();
                    $attendanceData['employee_id'] = $employeeId;
                    $attendanceData['attendance_date'] = $date;
                    $attendanceData['check_in'] = null;
                    $attendanceData['check_out'] = null;
                    $attendanceData['notes'] = null;
                    $attendanceData['created_by'] = $userId;
                    $attendanceData['created_at'] = $now;

                    $success = $db->table('attendances')
                        ->insert($attendanceData);
                }

                if (!$success) {
                    throw new \RuntimeException('Gagal menyimpan perubahan absensi.');
                }

                $saved++;

            }

            if ($db->transStatus() === false) {

                throw new \RuntimeException(

                    'Transaksi absensi gagal.'

                );

            }

            $db->transCommit();

            return redirect()

                ->to($url)

                ->with(

                    'success',

                    $saved . ' catatan disimpan, '

                    . $deleted . ' catatan dihapus.'

                );

        } catch (\Throwable $e) {

            if ($transactionStarted) {

                $db->transRollback();

            }

            log_message(

                'error',

                'Attendance bulk: ' . $e->getMessage()

            );

            return redirect()

                ->to($url)

                ->with('error', $e->getMessage());

        }

    }

}
