<?php
$payrolls = $payrolls ?? [];
$stats = $stats ?? [];
$month = (int) ($month ?? date('n'));
$year = (int) ($year ?? date('Y'));

$months = [
    1 => 'Januari', 2 => 'Februari',
    3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober',
    11 => 'November', 12 => 'Desember',
];

$money = static fn($value) =>
    'Rp' . number_format((float) $value, 2, ',', '.');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payroll Management | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body { background:#f4f6fa; color:#1e293b; }
        .container-main { max-width:1400px; margin:auto; padding:30px; }
        .panel {
            background:white; border-radius:12px; padding:23px;
            box-shadow:0 3px 14px rgba(0,0,0,.05);
        }
        .metric { font-size:24px; font-weight:700; }
        .table th { background:#f8fafc; white-space:nowrap; }
    </style>
</head>
<body>
<div class="container-main">

    <div class="d-flex justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1">Payroll Management</h3>
            <p class="text-secondary mb-0">
                Penggajian bulanan dan rekap kehadiran.
            </p>
        </div>
        <a href="<?= site_url('dashboard') ?>"
           class="btn btn-outline-secondary">Dashboard</a>
    </div>

    <?php foreach (['success','error'] as $type): ?>
        <?php if ($message = session()->getFlashdata($type)): ?>
            <div class="alert alert-<?= $type === 'success' ? 'success' : 'danger' ?>">
                <?= esc($message) ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="panel mb-4">
        <h5 class="fw-bold mb-3">Periode Payroll</h5>

        <form method="GET" action="<?= site_url('payroll') ?>"
              class="row g-3 align-items-end">

            <div class="col-md-5">
                <label class="form-label">Bulan</label>
                <select class="form-select" name="month">
                    <?php foreach ($months as $number => $name): ?>
                        <option value="<?= $number ?>"
                            <?= $month === $number ? 'selected' : '' ?>>
                            <?= esc($name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Tahun</label>
                <input type="number" name="year"
                       min="2000" max="2100"
                       value="<?= $year ?>"
                       class="form-control" required>
            </div>

            <div class="col-md-3">
                <button class="btn btn-primary w-100">
                    Tampilkan
                </button>
            </div>
        </form>

        <hr>

        <form method="POST"
              action="<?= site_url('payroll/generate') ?>"
              onsubmit="return confirm('Buat draft gaji untuk karyawan aktif yang belum memiliki payroll pada periode ini?');">
            <?= csrf_field() ?>

            <input type="hidden" name="month" value="<?= $month ?>">
            <input type="hidden" name="year" value="<?= $year ?>">

            <button class="btn btn-success">
                <i class="bi bi-plus-circle"></i>
                Generate Draft Payroll
            </button>
        </form>
        
        <a href="<?= site_url('payroll/export') . '?' .
            http_build_query([
                'month' => $month,
                'year' => $year
            ]) ?>"
        class="btn btn-outline-success mt-3">

            <i class="bi bi-file-earmark-spreadsheet"></i>
            Export Laporan Gaji

        </a>

        <div class="form-text mt-2">
            Generate tidak menimpa payroll yang sudah ada.
            Rekap kehadiran disalin saat draft dibuat.
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="panel h-100">
                <div class="text-secondary">Total Payroll</div>
                <div class="metric"><?= (int) ($stats['total'] ?? 0) ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel h-100">
                <div class="text-secondary">Draft</div>
                <div class="metric"><?= (int) ($stats['draft'] ?? 0) ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel h-100">
                <div class="text-secondary">Final</div>
                <div class="metric"><?= (int) ($stats['finalized'] ?? 0) ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel h-100">
                <div class="text-secondary">Total Gaji Bersih</div>
                <div class="metric"><?= $money($stats['total_net'] ?? 0) ?></div>
            </div>
        </div>
    </div>

    <div class="panel">
        <h5 class="fw-bold mb-3">
            Payroll <?= esc($months[$month]) ?> <?= $year ?>
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Karyawan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Potongan</th>
                        <th>Gaji Bersih</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($payrolls): ?>
                    <?php foreach ($payrolls as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <strong><?= esc($row['full_name']) ?></strong>
                                <div class="text-secondary small">
                                    <?= esc($row['employee_code']) ?>
                                </div>
                            </td>
                            <td><?= $money($row['basic_salary']) ?></td>
                            <td><?= $money($row['allowance']) ?></td>
                            <td><?= $money($row['deduction']) ?></td>
                            <td class="fw-bold">
                                <?= $money($row['net_salary']) ?>
                            </td>
                            <td>
                                <span class="badge bg-<?=
                                    $row['status'] === 'finalized'
                                    ? 'success' : 'warning text-dark'
                                ?>">
                                    <?= $row['status'] === 'finalized'
                                        ? 'Final' : 'Draft' ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'draft'): ?>
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="<?= site_url(
                                           'payroll/edit/' . $row['id']
                                       ) ?>">
                                        Edit
                                    </a>
                                <?php else: ?>
                                    <a class="btn btn-sm btn-outline-success"
                                       href="<?= site_url(
                                           'payroll/slip/' . $row['id']
                                       ) ?>">
                                        Slip Gaji
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">
                            Belum ada payroll untuk periode ini.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="small text-secondary mb-0">
            Total gaji di atas adalah nominal payroll yang dihitung,
            bukan bukti pembayaran gaji telah dilakukan.
        </p>
    </div>

</div>
</body>
</html>
