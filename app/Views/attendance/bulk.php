<?php

$employees = $employees ?? [];
$dates = $dates ?? [];
$records = $records ?? [];
$lockedIds = $lockedIds ?? [];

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

$days = [
    1 => 'Sen',
    2 => 'Sel',
    3 => 'Rab',
    4 => 'Kam',
    5 => 'Jum',
];

$today = date('Y-m-d');

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Absensi Massal | IBMS</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            color: #243044;
        }

        .page {
            padding: 25px;
            max-width: 1700px;
            margin: auto;
        }

        .panel {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 14px rgba(0,0,0,.04);
        }

        .attendance-table {
            font-size: 13px;
            white-space: nowrap;
        }

        .attendance-table th,
        .attendance-table td {
            padding: 8px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #e5e7eb;
        }

        .attendance-table th {
            background: #f1f5f9;
        }

        .employee-cell {
            position: sticky;
            left: 0;
            z-index: 2;
            background: white !important;
            text-align: left !important;
            min-width: 180px;
        }

        thead .employee-cell {
            background: #f1f5f9 !important;
            z-index: 3;
        }

        .attendance-select {
            min-width: 94px;
            font-size: 12px;
            padding: 6px;
        }

        .attendance-select.pending {
            background: #f8fafc;
        }

        .attendance-select.changed {
            outline: 2px solid #2563eb;
            outline-offset: 1px;
        }

        .status-info {
            font-size: 13px;
            color: #64748b;
        }

        @media(max-width:768px) {
            .page {
                padding: 12px;
            }

            .panel {
                padding: 14px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-calendar3"></i>
                Absensi Massal Bulanan
            </h3>

            <p class="text-secondary mb-0">
                Catat kehadiran seluruh karyawan
                dalam satu halaman.
            </p>
        </div>

        <a href="<?= site_url('attendance') ?>"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Attendance
        </a>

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

    <!-- FILTER PERIODE -->
    <div class="panel mb-4">

        <form method="GET"
              action="<?= site_url('attendance/bulk') ?>">

            <div class="row g-3 align-items-end">

                <div class="col-md-5">
                    <label class="form-label">
                        Bulan
                    </label>

                    <select name="month" class="form-select">

                        <?php foreach ($months as $number => $name): ?>
                            <option value="<?= $number ?>"
                                <?= (int) $month === $number
                                    ? 'selected' : '' ?>>
                                <?= esc($name) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        Tahun
                    </label>

                    <input type="number"
                           name="year"
                           min="2000"
                           max="2100"
                           class="form-control"
                           value="<?= (int) $year ?>"
                           required>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                        Tampilkan
                    </button>
                </div>

            </div>

        </form>

    </div>

    <div class="panel mb-4">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-2 mb-3">

            <div>
                <h5 class="fw-bold mb-1">
                    Kalender Kehadiran
                </h5>

                <div class="text-secondary small">
                    <?= esc($months[(int) $month]) ?>
                    <?= (int) $year ?>
                    · <?= count($employees) ?> karyawan aktif
                    · <?= count($dates) ?> hari Senin–Jumat
                </div>
            </div>

            <span class="badge bg-primary">
                Input Massal
            </span>

        </div>

        <div class="alert alert-info small">
            Pilih status untuk tanggal yang memang sudah
            diverifikasi. Tanda <strong>—</strong> berarti
            Belum Tercatat, bukan Alpa.
            Hari libur nasional atau libur perusahaan
            tidak otomatis ditentukan oleh kalender ini.
        </div>

        <form method="POST"
              action="<?= site_url('attendance/bulk-save') ?>"
              id="bulkForm">

            <?= csrf_field() ?>

            <input type="hidden"
                   name="month"
                   value="<?= (int) $month ?>">

            <input type="hidden"
                   name="year"
                   value="<?= (int) $year ?>">

            <input type="hidden"
                   name="changes"
                   id="changesInput"
                   value="[]">

            <div class="table-responsive">

                <table class="attendance-table table">

                    <thead>
                        <tr>
                            <th class="employee-cell">
                                Nama Karyawan
                            </th>

                            <?php foreach ($dates as $date): ?>

                                <?php
                                $dateObj = new DateTimeImmutable($date);
                                $dayNumber = (int) $dateObj->format('N');
                                ?>

                                <th>
                                    <?= esc($days[$dayNumber]) ?>
                                    <div>
                                        <?= esc($dateObj->format('d')) ?>
                                    </div>
                                </th>

                            <?php endforeach; ?>

                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!$employees): ?>

                            <tr>
                                <td colspan="<?= count($dates) + 1 ?>">
                                    Belum ada karyawan aktif.
                                </td>
                            </tr>

                        <?php endif; ?>

                        <?php foreach ($employees as $employee): ?>

                            <?php
                            $employeeId = (int) $employee['id'];

                            $locked = in_array(
                                $employeeId,
                                $lockedIds,
                                true
                            );
                            ?>

                            <tr>

                                <td class="employee-cell">

                                    <strong>
                                        <?= esc($employee['full_name']) ?>
                                    </strong>

                                    <div class="text-secondary small">
                                        <?= esc($employee['employee_code']) ?>
                                    </div>

                                    <?php if ($locked): ?>
                                        <div class="text-danger small">
                                            <i class="bi bi-lock"></i>
                                            Payroll Final
                                        </div>
                                    <?php endif; ?>

                                </td>

                                <?php foreach ($dates as $date): ?>

                                    <?php
                                    $current = $records[$employeeId][$date]
                                        ?? '';

                                    $future = $date > $today;
                                    $disabled = $locked || $future;
                                    ?>

                                    <td>

                                        <select
                                            class="form-select attendance-select
                                                <?= $current === '' ? 'pending' : '' ?>"
                                            data-employee="<?= $employeeId ?>"
                                            data-date="<?= esc($date) ?>"
                                            data-original="<?= esc($current) ?>"
                                            <?= $disabled ? 'disabled' : '' ?>
                                            title="<?= $locked
                                                ? 'Payroll sudah final'
                                                : ($future
                                                    ? 'Tanggal mendatang'
                                                    : 'Pilih status absensi') ?>">

                                            <option value=""
                                                <?= $current === ''
                                                    ? 'selected' : '' ?>>
                                                —
                                            </option>

                                            <option value="present"
                                                <?= $current === 'present'
                                                    ? 'selected' : '' ?>>
                                                Hadir
                                            </option>

                                            <option value="leave"
                                                <?= $current === 'leave'
                                                    ? 'selected' : '' ?>>
                                                Izin
                                            </option>

                                            <option value="sick"
                                                <?= $current === 'sick'
                                                    ? 'selected' : '' ?>>
                                                Sakit
                                            </option>

                                            <option value="absent"
                                                <?= $current === 'absent'
                                                    ? 'selected' : '' ?>>
                                                Alpa
                                            </option>

                                        </select>

                                    </td>

                                <?php endforeach; ?>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3 mt-3">

                <div class="status-info">
                    Perubahan belum disimpan:
                    <strong id="changeCount">0</strong>
                </div>

                <button type="submit"
                        class="btn btn-success"
                        id="saveButton"
                        disabled>
                    <i class="bi bi-save"></i>
                    Simpan Semua Perubahan
                </button>

            </div>

        </form>

    </div>

    <div class="panel">
        <h6 class="fw-bold">Keterangan</h6>

        <p class="small text-secondary mb-0">
            Hadir = bekerja,
            Izin = tidak masuk dengan izin,
            Sakit = tidak masuk karena sakit,
            Alpa = tidak hadir tanpa izin.
            Absensi yang belum tercatat tidak dihitung
            sebagai hadir maupun alpa.
            Setelah mengubah absensi, pastikan rekap benar
            sebelum membuat Payroll.
        </p>
    </div>

</div>

<script>
(function () {

    const form = document.getElementById('bulkForm');
    const input = document.getElementById('changesInput');
    const counter = document.getElementById('changeCount');
    const button = document.getElementById('saveButton');

    const selections = document.querySelectorAll(
        '.attendance-select'
    );

    const changes = new Map();

    selections.forEach(function (select) {

        select.addEventListener('change', function () {

            const employeeId = this.dataset.employee;
            const date = this.dataset.date;
            const original = this.dataset.original;
            const status = this.value;

            const key = employeeId + ':' + date;

            if (status === original) {
                changes.delete(key);
                this.classList.remove('changed');
            } else {
                changes.set(key, {
                    employee_id: Number(employeeId),
                    date: date,
                    status: status
                });

                this.classList.add('changed');
            }

            counter.textContent = changes.size;
            button.disabled = changes.size === 0;

        });

    });

    form.addEventListener('submit', function (event) {

        if (changes.size === 0) {
            event.preventDefault();
            return;
        }

        const count = changes.size;

        if (!confirm(
            'Simpan ' + count + ' perubahan absensi?'
        )) {
            event.preventDefault();
            return;
        }

        input.value = JSON.stringify(
            Array.from(changes.values())
        );

    });

})();
</script>

</body>
</html>
