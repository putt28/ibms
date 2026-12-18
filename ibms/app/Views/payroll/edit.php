<?php
$payroll = $payroll ?? [];

$money = static fn($value) =>
    'Rp' . number_format((float) $value, 2, ',', '.');

$back = site_url('payroll') . '?' . http_build_query([
    'month' => $payroll['payroll_month'],
    'year' => $payroll['payroll_year'],
]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Draft Payroll | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <style>
        body { background:#f4f6fa; }
        .wrap { max-width:850px; margin:35px auto; padding:0 15px; }
        .panel { background:white; padding:28px; border-radius:14px; }
    </style>
</head>
<body>
<div class="wrap">

    <div class="d-flex justify-content-between mb-4">
        <h3 class="fw-bold">Edit Draft Payroll</h3>
        <a href="<?= $back ?>" class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    <?php foreach (['success','error'] as $type): ?>
        <?php if ($message = session()->getFlashdata($type)): ?>
            <div class="alert alert-<?= $type === 'success' ? 'success' : 'danger' ?>">
                <?= esc($message) ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="panel mb-4">
        <h5 class="fw-bold"><?= esc($payroll['full_name']) ?></h5>

        <p class="text-secondary">
            <?= esc($payroll['employee_code']) ?> —
            <?= esc($payroll['position']) ?>
        </p>

        <p><strong>Gaji Pokok:</strong>
            <?= $money($payroll['basic_salary']) ?>
        </p>

        <div class="row g-2 mb-4">
            <div class="col-3">Hadir: <?= (int) $payroll['present_days'] ?></div>
            <div class="col-3">Izin: <?= (int) $payroll['leave_days'] ?></div>
            <div class="col-3">Sakit: <?= (int) $payroll['sick_days'] ?></div>
            <div class="col-3">Alpa: <?= (int) $payroll['absent_days'] ?></div>
        </div>

        <form method="POST"
              action="<?= site_url('payroll/update/' . $payroll['id']) ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Tunjangan (Rp)</label>
                    <input type="number" name="allowance"
                           min="0" step="0.01"
                           class="form-control"
                           value="<?= esc($payroll['allowance']) ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Potongan (Rp)</label>
                    <input type="number" name="deduction"
                           min="0" step="0.01"
                           class="form-control"
                           value="<?= esc($payroll['deduction']) ?>"
                           required>
                </div>

                <div class="col-12">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control"
                              rows="3"><?= esc($payroll['notes'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="alert alert-info mt-4">
                Gaji bersih = gaji pokok + tunjangan − potongan.
                Perubahan harus disimpan sebelum finalisasi.
            </div>

            <button class="btn btn-primary">
                Simpan Draft
            </button>
        </form>
    </div>

    <div class="panel">
        <h5 class="fw-bold">Finalisasi Payroll</h5>
        <p class="text-secondary">
            Setelah difinalisasi, nominal payroll tidak dapat diedit
            melalui halaman ini.
        </p>

        <form method="POST"
              action="<?= site_url('payroll/finalize/' . $payroll['id']) ?>"
              onsubmit="return confirm('Finalisasi payroll ini? Pastikan nominal dan rekapnya benar.');">
            <?= csrf_field() ?>

            <button class="btn btn-success">
                Finalisasi Payroll
            </button>
        </form>
    </div>

</div>
</body>
</html>
