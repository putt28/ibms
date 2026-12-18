<?php

$salesStats = $salesStats ?? [];
$purchaseStats = $purchaseStats ?? [];
$inventoryStats = $inventoryStats ?? [];
$paymentStats = $paymentStats ?? [];
$recentPayments = $recentPayments ?? [];
$receivables = $receivables ?? [];

$money = static function ($value): string {
    return 'Rp' . number_format(
        (float) $value,
        2,
        ',',
        '.'
    );
};

$cards = [
    [
        'label' => 'Total Penjualan',
        'value' => $salesStats['total_sales'] ?? 0,
        'icon' => 'bi-graph-up-arrow',
        'color' => 'primary',
    ],
    [
        'label' => 'Pembayaran Diterima',
        'value' => $paymentStats['total_received'] ?? 0,
        'icon' => 'bi-cash-coin',
        'color' => 'success',
    ],
    [
        'label' => 'Piutang Pelanggan',
        'value' => $salesStats['receivables'] ?? 0,
        'icon' => 'bi-hourglass-split',
        'color' => 'danger',
    ],
    [
        'label' => 'Nilai Purchase Order',
        'value' => $purchaseStats['purchase_value'] ?? 0,
        'icon' => 'bi-cart-check',
        'color' => 'warning',
    ],
    [
        'label' => 'Nilai Persediaan',
        'value' => $inventoryStats['inventory_value'] ?? 0,
        'icon' => 'bi-box-seam',
        'color' => 'info',
    ],
];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Finance Management | IBMS</title>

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

        .main-content {
            max-width: 1440px;
            margin: auto;
            padding: 30px;
        }

        .stat-card, .content-card {
            background: #ffffff;
            border-radius: 13px;
            padding: 23px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            height: 100%;
        }

        .stat-icon {
            font-size: 23px;
            margin-bottom: 12px;
        }

        .stat-value {
            font-size: 23px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .stat-label {
            font-size: 13px;
            color: #64748b;
        }

        .table th {
            white-space: nowrap;
            background: #f8fafc;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
            }

            .stat-value {
                font-size: 19px;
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
                <i class="bi bi-wallet2"></i>
                Finance Management
            </h3>

            <p class="text-secondary mb-0">
                Ringkasan keuangan operasional IBMS.
            </p>
        </div>

        <a href="<?= site_url('dashboard') ?>"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali ke Dashboard
        </a>
    </div>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <?php foreach ($cards as $card): ?>

            <div class="col-md-6 col-xl-4">
                <div class="stat-card">

                    <div class="stat-icon text-<?= esc($card['color']) ?>">
                        <i class="bi <?= esc($card['icon']) ?>"></i>
                    </div>

                    <div class="stat-label">
                        <?= esc($card['label']) ?>
                    </div>

                    <div class="stat-value">
                        <?= $money($card['value']) ?>
                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>

    <!-- TOTAL AKTIVITAS -->
    <div class="content-card mb-4">
        <h5 class="fw-bold mb-3">
            Ringkasan Aktivitas
        </h5>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="text-secondary small">
                    Transaksi Penjualan Aktif
                </div>
                <h4 class="fw-bold">
                    <?= (int) ($salesStats['total_transactions'] ?? 0) ?>
                </h4>
            </div>

            <div class="col-md-4">
                <div class="text-secondary small">
                    Purchase Order Tidak Dibatalkan
                </div>
                <h4 class="fw-bold">
                    <?= (int) ($purchaseStats['total_po'] ?? 0) ?>
                </h4>
            </div>

            <div class="col-md-4">
                <div class="text-secondary small">
                    Jumlah Pembayaran Pelanggan
                </div>
                <h4 class="fw-bold">
                    <?= (int) ($paymentStats['payment_count'] ?? 0) ?>
                </h4>
            </div>

        </div>
    </div>

    <!-- PIUTANG PELANGGAN -->
    <div class="content-card mb-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-hourglass-split text-danger"></i>
            Daftar Piutang Pelanggan
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Dibayar</th>
                        <th>Sisa Piutang</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($receivables): ?>

                    <?php foreach ($receivables as $i => $sale): ?>

                        <?php
                        $remaining = max(
                            0,
                            (float) $sale['grand_total']
                            - (float) $sale['paid_amount']
                        );
                        ?>

                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <a href="<?= site_url(
                                    'sales/detail/' . $sale['id']
                                ) ?>">
                                    <?= esc($sale['invoice_number']) ?>
                                </a>
                            </td>

                            <td><?= esc($sale['customer_name']) ?></td>

                            <td>
                                <?= esc(date(
                                    'd-m-Y',
                                    strtotime($sale['sale_date'])
                                )) ?>
                            </td>

                            <td>
                                <?= $money($sale['grand_total']) ?>
                            </td>

                            <td class="text-success">
                                <?= $money($sale['paid_amount']) ?>
                            </td>

                            <td class="text-danger fw-bold">
                                <?= $money($remaining) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7"
                            class="text-center text-secondary py-4">
                            Tidak ada piutang pelanggan.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- RIWAYAT PEMBAYARAN -->
    <div class="content-card mb-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-cash-coin text-success"></i>
            10 Pembayaran Pelanggan Terbaru
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Referensi</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($recentPayments): ?>

                    <?php foreach ($recentPayments as $i => $payment): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <?= esc(date(
                                    'd-m-Y H:i',
                                    strtotime($payment['payment_date'])
                                )) ?>
                            </td>

                            <td>
                                <a href="<?= site_url(
                                    'sales/detail/' . $payment['sales_id']
                                ) ?>">
                                    <?= esc($payment['invoice_number']) ?>
                                </a>
                            </td>

                            <td>
                                <?= esc($payment['customer_name']) ?>
                            </td>

                            <td>
                                <?= esc(strtoupper(
                                    $payment['payment_method']
                                )) ?>
                            </td>

                            <td>
                                <?= esc(
                                    $payment['reference_number'] ?: '-'
                                ) ?>
                            </td>

                            <td class="fw-bold text-success">
                                <?= $money($payment['amount']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7"
                            class="text-center text-secondary py-4">
                            Belum ada pembayaran pelanggan.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>

        Halaman ini merupakan ringkasan keuangan operasional,
        bukan laporan laba rugi atau arus kas lengkap.
        Nilai PO bukan pengeluaran kas, dan nilai persediaan
        menggunakan saldo stok terkini.
    </div>

</div>
</body>
</html>
