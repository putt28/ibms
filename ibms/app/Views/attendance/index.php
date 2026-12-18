<?php

$isAdmin = $isAdmin ?? false;
$employees = $employees ?? [];
$attendances = $attendances ?? [];
$summary = $summary ?? [];
$totals = $totals ?? [];

$month = (int) ($month ?? date('n'));
$year = (int) ($year ?? date('Y'));

$labels = [
    'present' => 'Hadir',
    'leave' => 'Izin',
    'sick' => 'Sakit',
    'absent' => 'Alpa',
];

$colors = [
    'present' => 'success',
    'leave' => 'info',
    'sick' => 'warning',
    'absent' => 'danger',
];

$months = [
    1 => 'Januari', 2 => 'Februari',
    3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober',
    11 => 'November', 12 => 'Desember',
];

$errors = session()->getFlashdata('errors') ?? [];
$error = session()->getFlashdata('error');
$success = session()->getFlashdata('success');

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Attendance Management | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .main-content {
            max-width: 1450px;
            margin: auto;
            padding: 30px;
        }

        .content-card {
            background: white;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
        }

        .table th {
            background: #f8fafc;
            white-space: nowrap;
            font-size: 13px;
        }

        .table td {
            vertical-align: middle;
        }

        .edit-row input,
        .edit-row select {
            min-width: 105px;
        }

        @media(max-width: 768px) {
            .main-content {
                padding: 15px;
            }

            .content-card {
                padding: 16px;
            }
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white;
            }

            .main-content {
                padding: 0;
            }

            .content-card {
                box-shadow: none;
            }
        }
    </style>
</head>

<body>

<div class="main-content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-calendar-check"></i>
                Attendance Management
            </h3>

            <p class="text-secondary mb-0">
                <?= $isAdmin
                    ? 'Pencatatan dan rekap kehadiran karyawan.'
                    : 'Riwayat kehadiran pribadi.' ?>
            </p>
        </div>

        <div class="d-flex gap-2 no-print">
            <button type="button"
                    onclick="window.print()"
                    class="btn btn-outline-primary">
                <i class="bi bi-printer"></i>
                Cetak
            </button>

            <a href="<?= site_url('dashboard') ?>"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
                Dashboard
            </a>
        </div>
    </div>

    <!-- PESAN -->
    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= esc($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= esc($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($errors as $message): ?>
                    <li><?= esc($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- FILTER BULAN -->

    <?php if ($isAdmin): ?>
        <div class="mb-4 no-print">
            <a href="<?= site_url('attendance/bulk') ?>"
            class="btn btn-success">
                <i class="bi bi-calendar3"></i>
                Absensi Massal Bulanan
            </a>
        </div>
    <?php endif; ?>

    <div class="content-card mb-4 no-print">

        <h5 class="fw-bold mb-3">
            Filter Periode
        </h5>

        <form method="GET"
              action="<?= site_url('attendance') ?>">

            <div class="row g-3 align-items-end">

                <div class="col-md-5">
                    <label class="form-label">Bulan</label>

                    <select name="month"
                            class="form-select">

                        <?php foreach ($months as $number => $name): ?>
                            <option value="<?= $number ?>"
                                <?= $month === $number
                                    ? 'selected' : '' ?>>
                                <?= esc($name) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tahun</label>

                    <input type="number"
                           name="year"
                           min="2000"
                           max="2100"
                           value="<?= $year ?>"
                           class="form-control"
                           required>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i>
                        Tampilkan
                    </button>
                </div>

            </div>
        </form>
    </div>

    <p class="text-secondary">
        Periode:
        <strong>
            <?= esc($months[$month] ?? '-') ?>
            <?= $year ?>
        </strong>
    </p>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <?php foreach ([
            'present' => 'Hadir',
            'leave' => 'Izin',
            'sick' => 'Sakit',
            'absent' => 'Alpa'
        ] as $key => $label): ?>

            <div class="col-6 col-lg-3">
                <div class="content-card h-100">

                    <div class="text-secondary">
                        <?= esc($label) ?>
                    </div>

                    <div class="stat-number text-<?=
                        esc($colors[$key])
                    ?>">
                        <?= (int) ($totals[$key] ?? 0) ?>
                    </div>

                    <div class="small text-secondary">
                        Catatan absensi
                    </div>

                </div>
            </div>

        <?php endforeach; ?>

    </div>

    <!-- FORM CATAT ABSENSI -->
    <?php if ($isAdmin): ?>

        <div class="content-card mb-4 no-print">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-plus-circle"></i>
                Catat / Perbarui Absensi
            </h5>

            <p class="text-secondary small">
                Jika karyawan sudah memiliki absensi pada
                tanggal yang dipilih, data lama akan diperbarui.
            </p>

            <form method="POST"
                  action="<?= site_url('attendance/store') ?>">

                <?= csrf_field() ?>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Karyawan *
                        </label>

                        <select name="employee_id"
                                class="form-select"
                                required>

                            <option value="">
                                -- Pilih Karyawan --
                            </option>

                            <?php foreach ($employees as $employee): ?>

                                <option value="<?= (int) $employee['id'] ?>"
                                    <?= (string) old('employee_id') ===
                                        (string) $employee['id']
                                        ? 'selected' : '' ?>>

                                    <?= esc($employee['employee_code']) ?>
                                    -
                                    <?= esc($employee['full_name']) ?>

                                    <?= $employee['status'] === 'inactive'
                                        ? '(Nonaktif)' : '' ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">
                            Tanggal *
                        </label>

                        <input type="date"
                               name="attendance_date"
                               value="<?= esc(old(
                                   'attendance_date',
                                   date('Y-m-d')
                               )) ?>"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">
                            Status *
                        </label>

                        <select name="status"
                                id="attendanceStatus"
                                class="form-select"
                                required>

                            <?php foreach ($labels as $key => $label): ?>
                                <option value="<?= esc($key) ?>"
                                    <?= old('status', 'present') === $key
                                        ? 'selected' : '' ?>>
                                    <?= esc($label) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">
                            Jam Masuk
                        </label>

                        <input type="time"
                               name="check_in"
                               id="checkIn"
                               value="<?= esc(old('check_in', '08:00')) ?>"
                               class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">
                            Jam Pulang
                        </label>

                        <input type="time"
                               name="check_out"
                               id="checkOut"
                               value="<?= esc(old('check_out')) ?>"
                               class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Catatan
                        </label>

                        <input type="text"
                               name="notes"
                               value="<?= esc(old('notes')) ?>"
                               class="form-control"
                               placeholder="Keterangan tambahan">
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit"
                                class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            Simpan Absensi
                        </button>
                    </div>

                </div>
            </form>
        </div>

    <?php endif; ?>

    <!-- REKAP KARYAWAN -->
    <div class="content-card mb-4">

        <h5 class="fw-bold mb-3">
            Rekap Kehadiran per Karyawan
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Karyawan</th>
                        <th>Hadir</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Alpa</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($summary): ?>

                    <?php $number = 1; ?>

                    <?php foreach ($summary as $item): ?>
                        <tr>
                            <td><?= $number++ ?></td>

                            <td>
                                <?= esc($item['employee_code']) ?>
                            </td>

                            <td>
                                <?= esc($item['full_name']) ?>
                            </td>

                            <td class="text-success fw-bold">
                                <?= (int) $item['present'] ?>
                            </td>

                            <td>
                                <?= (int) $item['leave'] ?>
                            </td>

                            <td>
                                <?= (int) $item['sick'] ?>
                            </td>

                            <td class="text-danger fw-bold">
                                <?= (int) $item['absent'] ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7"
                            class="text-center text-secondary py-4">
                            Tidak ada karyawan yang dapat ditampilkan.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>

    <!-- RIWAYAT ATTENDANCE -->
    <div class="content-card">

        <h5 class="fw-bold mb-3">
            Riwayat Absensi
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Status</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Catatan</th>

                        <?php if ($isAdmin): ?>
                            <th class="no-print">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>

                <?php if ($attendances): ?>

                    <?php foreach ($attendances as $i => $attendance): ?>

                        <?php
                        $status = $attendance['status'];

                        $checkIn = $attendance['check_in']
                            ? substr($attendance['check_in'], 0, 5)
                            : '-';

                        $checkOut = $attendance['check_out']
                            ? substr($attendance['check_out'], 0, 5)
                            : '-';
                        ?>

                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <?= esc(date(
                                    'd-m-Y',
                                    strtotime($attendance['attendance_date'])
                                )) ?>
                            </td>

                            <td>
                                <?= esc($attendance['full_name']) ?>
                            </td>

                            <td>
                                <span class="badge bg-<?=
                                    esc($colors[$status] ?? 'secondary')
                                ?>">
                                    <?= esc($labels[$status] ?? $status) ?>
                                </span>
                            </td>

                            <td><?= esc($checkIn) ?></td>
                            <td><?= esc($checkOut) ?></td>

                            <td>
                                <?= esc($attendance['notes'] ?? '-') ?>
                            </td>

                            <?php if ($isAdmin): ?>
                                <td class="no-print">
                                    <form method="POST"
                                          action="<?= site_url(
                                              'attendance/delete/'
                                              . $attendance['id']
                                          ) ?>"
                                          onsubmit="return confirm('Hapus catatan absensi ini secara permanen?');">

                                        <?= csrf_field() ?>

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            <?php endif; ?>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="<?= $isAdmin ? 8 : 7 ?>"
                            class="text-center text-secondary py-4">

                            Belum ada catatan absensi
                            pada periode ini.

                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>

        <div class="text-secondary small mt-3">
            Rekap menghitung catatan absensi yang tersimpan.
            Hari tanpa catatan tidak otomatis dianggap alpa.
            Koreksi dilakukan melalui formulir absensi dengan
            karyawan dan tanggal yang sama.
        </div>
    </div>

</div>

<script>
(function () {
    const status = document.getElementById('attendanceStatus');
    const checkIn = document.getElementById('checkIn');
    const checkOut = document.getElementById('checkOut');

    if (!status || !checkIn || !checkOut) return;

    function updateTimeFields() {
        const isPresent = status.value === 'present';

        checkIn.disabled = !isPresent;
        checkOut.disabled = !isPresent;
        checkIn.required = isPresent;
    }

    status.addEventListener('change', updateTimeFields);
    updateTimeFields();
})();
</script>

</body>
</html>
