<?php

$payrolls = $payrolls ?? [];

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

    <title>My Payslip | IBMS</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .main-container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .content-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 26px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
        }

        .table th {
            background: #f8fafc;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: #64748b;
        }

        .empty-state i {
            font-size: 42px;
            color: #94a3b8;
        }
    </style>

</head>

<body>

<div class="main-container">

    <!-- HEADER -->
    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="page-title mb-1">
                <i class="bi bi-file-earmark-text text-primary"></i>
                My Payslip
            </h2>

            <p class="text-secondary mb-0">
                Riwayat slip gaji pribadi karyawan
            </p>
        </div>

        <a href="<?= site_url('dashboard') ?>"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali ke Dashboard

        </a>

    </div>

    <!-- NOTIFIKASI -->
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

    <!-- CARD SLIP GAJI -->
    <div class="content-card">

        <div class="d-flex justify-content-between
                    align-items-center mb-4">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-wallet2"></i>
                Daftar Slip Gaji
            </h5>

            <span class="badge bg-primary">
                <?= count($payrolls) ?> Slip
            </span>

        </div>

        <?php if (!empty($payrolls)): ?>

            <div class="table-responsive">

                <table class="table table-bordered
                              table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Periode Gaji</th>
                            <th>Gaji Bersih</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($payrolls as $i => $payroll): ?>

                        <?php
                        $monthNumber = (int) $payroll['payroll_month'];

                        $monthName = $months[$monthNumber] ?? '-';
                        ?>

                        <tr>

                            <td>
                                <?= $i + 1 ?>
                            </td>

                            <td>
                                <strong>
                                    <?= esc($monthName) ?>
                                    <?= (int) $payroll['payroll_year'] ?>
                                </strong>
                            </td>

                            <td class="fw-bold text-success">
                                Rp<?= number_format(
                                    (float) $payroll['net_salary'],
                                    2,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    Final
                                </span>
                            </td>

                            <td>
                                <a href="<?= site_url(
                                    'payslip/detail/' . $payroll['id']
                                ) ?>"
                                   class="btn btn-sm btn-primary">

                                    <i class="bi bi-eye"></i>
                                    Lihat Slip

                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="empty-state">

                <i class="bi bi-file-earmark-x"></i>

                <h5 class="mt-3 fw-bold">
                    Belum Ada Slip Gaji
                </h5>

                <p class="mb-0">
                    Slip gaji akan muncul setelah
                    Admin HRD atau Owner melakukan
                    finalisasi payroll dan akun login
                    terhubung dengan data karyawan.
                </p>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
