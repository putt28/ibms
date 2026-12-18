<?php

$attendance = $attendance ?? null;
$history = $history ?? [];

$hasCheckedIn = $attendance
    && $attendance['status'] === 'present'
    && !empty($attendance['check_in']);

$hasCheckedOut = $hasCheckedIn
    && !empty($attendance['check_out']);

$canCheckIn = !$locked && !$attendance;
$canCheckOut = !$locked && $hasCheckedIn && !$hasCheckedOut;

$statusLabels = [
    'present' => 'Hadir',
    'leave' => 'Izin',
    'sick' => 'Sakit',
    'absent' => 'Alpa'
];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Absensi Mandiri | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .main {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .panel {
            background: #fff;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .time-value {
            font-size: 30px;
            font-weight: 700;
        }

        .attendance-btn {
            padding: 15px;
            font-size: 17px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="main">

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-calendar-check"></i>
                Absensi Mandiri
            </h3>

            <p class="text-secondary mb-0">
                <?= esc($employee['full_name']) ?>
                |
                <?= esc($employee['employee_code']) ?>
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= site_url('dashboard') ?>"
               class="btn btn-outline-secondary">
                Dashboard
            </a>

            <form action="<?= site_url('logout') ?>" method="POST">
                <?= csrf_field() ?>
                <button class="btn btn-outline-danger"
                        type="submit">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <?php if ($message = session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($message = session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc($message) ?>
        </div>
    <?php endif; ?>

    <div class="panel mb-4">

        <h5 class="fw-bold mb-2">
            Absensi Hari Ini
        </h5>

        <p class="text-secondary">
            <?= date('d-m-Y', strtotime($today)) ?>
        </p>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <div class="border rounded-3 p-4 text-center">
                    <div class="text-secondary mb-2">
                        Jam Masuk
                    </div>

                    <div class="time-value text-success">
                        <?= $attendance && $attendance['check_in']
                            ? esc(substr($attendance['check_in'], 0, 5))
                            : '--:--' ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="border rounded-3 p-4 text-center">
                    <div class="text-secondary mb-2">
                        Jam Pulang
                    </div>

                    <div class="time-value text-primary">
                        <?= $attendance && $attendance['check_out']
                            ? esc(substr($attendance['check_out'], 0, 5))
                            : '--:--' ?>
                    </div>
                </div>
            </div>

        </div>

        <?php if ($locked): ?>
            <div class="alert alert-warning">
                Payroll bulan ini sudah Final.
                Absensi tidak dapat diubah.
            </div>
        <?php elseif ($attendance && !$hasCheckedIn): ?>
            <div class="alert alert-info">
                Absensi hari ini sudah tercatat dengan status
                <?= esc($statusLabels[$attendance['status']]
                    ?? $attendance['status']) ?>.
                Hubungi HRD untuk koreksi.
            </div>
        <?php endif; ?>

        <div class="row g-3">

            <div class="col-md-6">
                <form method="POST"
                      action="<?= site_url('attendance/check-in') ?>">

                    <?= csrf_field() ?>

                    <button type="submit"
                            class="btn btn-success attendance-btn w-100"
                            <?= !$canCheckIn ? 'disabled' : '' ?>>

                        <i class="bi bi-box-arrow-in-right"></i>
                        <?= $hasCheckedIn
                            ? 'Sudah Absen Masuk'
                            : 'Absen Masuk' ?>

                    </button>
                </form>
            </div>

            <div class="col-md-6">
                <form method="POST"
                      action="<?= site_url('attendance/check-out') ?>">

                    <?= csrf_field() ?>

                    <button type="submit"
                            class="btn btn-primary attendance-btn w-100"
                            <?= !$canCheckOut ? 'disabled' : '' ?>>

                        <i class="bi bi-box-arrow-right"></i>
                        <?= $hasCheckedOut
                            ? 'Sudah Absen Pulang'
                            : 'Absen Pulang' ?>

                    </button>
                </form>
            </div>

        </div>

    </div>

    <div class="panel">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-clock-history"></i>
            Riwayat Absensi Saya
        </h5>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Masuk</th>
                        <th>Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($history)): ?>

                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td>
                                <?= esc($row['attendance_date']) ?>
                            </td>

                            <td>
                                <?= !empty($row['check_in'])
                                    ? esc(substr($row['check_in'], 0, 5))
                                    : '-' ?>
                            </td>

                            <td>
                                <?= !empty($row['check_out'])
                                    ? esc(substr($row['check_out'], 0, 5))
                                    : '-' ?>
                            </td>

                            <td>
                                <span class="badge bg-secondary">
                                    <?= esc(
                                        $statusLabels[$row['status']]
                                        ?? $row['status']
                                    ) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4"
                            class="text-center text-secondary py-4">
                            Belum ada riwayat absensi.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
</html>
