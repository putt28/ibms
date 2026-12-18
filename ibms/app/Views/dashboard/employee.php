<?php

$employee = $employee ?? null;
$lastPayslip = $lastPayslip ?? null;

$attendanceStats = $attendanceStats ?? [
    'present' => 0,
    'leave' => 0,
    'sick' => 0,
    'absent' => 0,
];

$months = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Dashboard Karyawan | IBMS</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            color: #1e293b;
        }

        .main {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .panel {
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
            height: 100%;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 700;
        }

        .stat-label {
            color: #64748b;
            font-size: 14px;
        }

        .welcome {
            background: #eaf2ff;
            border-radius: 14px;
            padding: 25px;
        }
    </style>
</head>

<body>

<div class="main">

    <!-- TOMBOL LOGOUT KARYAWAN -->
    <div class="d-flex justify-content-end mb-3">

        <form action="<?= site_url('logout') ?>"
            method="POST">

            <?= csrf_field() ?>

            <button type="submit"
                    class="btn btn-danger">

                <i class="bi bi-box-arrow-right"></i>
                Logout

            </button>

        </form>

    </div>

    <div class="d-flex justify-content-between
                align-items-center gap-3 mb-4 flex-wrap">

        <div>
            <h3 class="fw-bold mb-1">
                Dashboard Karyawan
            </h3>

            <p class="text-secondary mb-0">
                Integrated Business Management System
            </p>
        </div>

        <div class="d-flex gap-2">
            <?php if (can('payslip')): ?>
<a href="<?= site_url('payslip') ?>"
               class="btn btn-primary">
                <i class="bi bi-file-earmark-text"></i>
                My Payslip
            </a>
<?php endif; ?>

            <?php if (can('my_attendance')): ?>
<a href="<?= site_url('attendance/me') ?>"
               class="btn btn-outline-primary">
                <i class="bi bi-calendar-check"></i>
                Attendance
            </a>
<?php endif; ?>
        </div>

    </div>

    <div class="welcome mb-4">

        <h4 class="fw-bold">
            Selamat datang,
            <?= esc($fullName ?? 'Karyawan') ?>!
        </h4>

        <?php if ($employee): ?>

            <div class="text-secondary">
                <?= esc($employee['employee_code']) ?>
                |
                <?= esc($employee['position']) ?>
                |
                <?= esc($employee['department']) ?>
            </div>

        <?php else: ?>

            <div class="alert alert-warning mt-3 mb-0">
                Akun Anda belum terhubung dengan
                data karyawan. Hubungi Admin HRD.
            </div>

        <?php endif; ?>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="panel">

                <div class="stat-label mb-2">
                    Slip Gaji Terakhir
                </div>

                <?php if ($lastPayslip): ?>

                    <div class="stat-value text-success">
                        Rp<?= number_format(
                            (float) $lastPayslip['net_salary'],
                            0,
                            ',',
                            '.'
                        ) ?>
                    </div>

                    <div class="text-secondary mt-2">
                        <?= esc(
                            $months[
                                (int) $lastPayslip['payroll_month']
                            ] ?? '-'
                        ) ?>
                        <?= (int) $lastPayslip['payroll_year'] ?>
                    </div>

                    <span class="badge bg-success mt-2">
                        Final
                    </span>

                <?php else: ?>

                    <div class="text-secondary">
                        Belum ada slip gaji Final.
                    </div>

                <?php endif; ?>

            </div>
        </div>

        <div class="col-md-6">
            <div class="panel">

                <div class="stat-label mb-2">
                    Total Kehadiran Bulan Ini
                </div>

                <div class="stat-value">
                    <?= (int) $attendanceStats['present'] ?>
                    <span class="fs-6 fw-normal text-secondary">
                        hari
                    </span>
                </div>

                <div class="text-secondary mt-2">
                    <?= esc($months[(int) date('n')]) ?>
                    <?= date('Y') ?>
                </div>

            </div>
        </div>

    </div>

    <div class="panel mb-4">

        <h5 class="fw-bold mb-4">
            Rekap Absensi Bulan Ini
        </h5>

        <div class="row g-3 text-center">

            <?php
            $items = [
                ['Hadir', 'present', 'success'],
                ['Izin', 'leave', 'primary'],
                ['Sakit', 'sick', 'warning'],
                ['Alpa', 'absent', 'danger'],
            ];
            ?>

            <?php foreach ($items as $item): ?>

                <div class="col-6 col-md-3">

                    <div class="border rounded-3 p-3">

                        <div class="text-secondary mb-2">
                            <?= esc($item[0]) ?>
                        </div>

                        <h3 class="fw-bold text-<?= esc($item[2]) ?>">
                            <?= (int) (
                                $attendanceStats[$item[1]] ?? 0
                            ) ?>
                        </h3>

                        <small class="text-secondary">
                            Hari tercatat
                        </small>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

    <div class="panel">

        <h5 class="fw-bold mb-3">
            Akses Cepat
        </h5>

        <div class="d-flex gap-2 flex-wrap">

            <?php if (can('payslip')): ?>
<a href="<?= site_url('payslip') ?>"
               class="btn btn-outline-success">

                <i class="bi bi-wallet2"></i>
                Lihat Slip Gaji

            </a>
<?php endif; ?>

            <?php if (can('my_attendance')): ?>
<a href="<?= site_url('attendance/me') ?>"
               class="btn btn-outline-primary">

                <i class="bi bi-calendar-check"></i>
                Lihat Attendance

            </a>
<?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>
