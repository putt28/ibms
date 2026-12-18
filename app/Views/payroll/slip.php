<?php
$payroll = $payroll ?? [];
$backUrl = $backUrl ?? site_url('dashboard');

$money = static fn($value) =>
    'Rp' . number_format((float) $value, 2, ',', '.');

$months = [
    1=>'Januari', 2=>'Februari', 3=>'Maret',
    4=>'April', 5=>'Mei', 6=>'Juni',
    7=>'Juli', 8=>'Agustus', 9=>'September',
    10=>'Oktober', 11=>'November', 12=>'Desember',
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Slip Gaji | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <style>
        body { background:#f4f6fa; }
        .slip {
            background:white; max-width:850px;
            margin:35px auto; padding:40px;
            border-radius:12px;
        }
        @page { size:A4 portrait; margin:15mm; }
        @media print {
            body { background:white; }
            .no-print { display:none !important; }
            .slip { max-width:none; padding:0; margin:0; }
        }
    </style>
</head>
<body>
<div class="slip">

    <div class="d-flex justify-content-end gap-2 no-print mb-4">
        <a href="<?= esc($backUrl) ?>"
           class="btn btn-outline-secondary">Kembali</a>
        <button onclick="window.print()"
                class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>

    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h3 class="fw-bold text-primary">IBMS.</h3>
            <small>Integrated Business Management System</small>
        </div>
        <div class="text-end">
            <h3 class="fw-bold">SLIP GAJI</h3>
            <strong>
                <?= esc($months[(int) $payroll['payroll_month']]) ?>
                <?= (int) $payroll['payroll_year'] ?>
            </strong>
        </div>
    </div>

    <hr class="my-4">

    <table class="table table-borderless">
        <tr>
            <td width="35%">Kode Karyawan</td>
            <td><?= esc($payroll['employee_code']) ?></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><strong><?= esc($payroll['full_name']) ?></strong></td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td><?= esc($payroll['position']) ?></td>
        </tr>
        <tr>
            <td>Departemen</td>
            <td><?= esc($payroll['department'] ?? '-') ?></td>
        </tr>
    </table>

    <h5 class="fw-bold mt-4">Rincian Penggajian</h5>

    <table class="table table-bordered">
        <tbody>
            <tr>
                <td>Gaji Pokok</td>
                <td class="text-end">
                    <?= $money($payroll['basic_salary']) ?>
                </td>
            </tr>
            <tr>
                <td>Tunjangan</td>
                <td class="text-end">
                    <?= $money($payroll['allowance']) ?>
                </td>
            </tr>
            <tr>
                <td>Potongan</td>
                <td class="text-end text-danger">
                    <?= $money($payroll['deduction']) ?>
                </td>
            </tr>
            <tr class="table-primary">
                <th>Gaji Bersih</th>
                <th class="text-end">
                    <?= $money($payroll['net_salary']) ?>
                </th>
            </tr>
        </tbody>
    </table>

    <h6 class="fw-bold mt-4">Rekap Kehadiran</h6>
    <p>
        Hadir: <?= (int) $payroll['present_days'] ?> hari |
        Izin: <?= (int) $payroll['leave_days'] ?> hari |
        Sakit: <?= (int) $payroll['sick_days'] ?> hari |
        Alpa: <?= (int) $payroll['absent_days'] ?> hari
    </p>

    <?php if (!empty($payroll['notes'])): ?>
        <p><strong>Catatan:</strong> <?= esc($payroll['notes']) ?></p>
    <?php endif; ?>

    <p class="small text-secondary mt-4">
        Status payroll:
        <strong><?= $payroll['status'] === 'finalized'
            ? 'Final' : 'Draft' ?></strong>.
        Dokumen ini adalah rincian perhitungan gaji,
        bukan bukti transfer atau pembayaran.
    </p>

</div>
</body>
</html>
