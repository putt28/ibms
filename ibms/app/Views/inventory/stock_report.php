<?php

/**
 * Variabel yang dikirim oleh Inventory Controller.
 *
 * @var string|null $title
 * @var array|null $products
 * @var array|null $movements
 * @var string|null $startDate
 * @var string|null $endDate
 * @var int|null $totalProducts
 * @var float|null $totalIn
 * @var float|null $totalOut
 * @var float|null $totalInventoryValue
 */

$title = is_string($title ?? null) ? $title : 'Laporan Persediaan';
$products = is_array($products ?? null) ? $products : [];
$movements = is_array($movements ?? null) ? $movements : [];

$startDate = $startDate ?? date('Y-m-01');
$endDate = $endDate ?? date('Y-m-d');

$totalProducts = (int) ($totalProducts ?? 0);
$totalIn = (float) ($totalIn ?? 0);
$totalOut = (float) ($totalOut ?? 0);
$totalInventoryValue = (float) ($totalInventoryValue ?? 0);

$formatStock = static function ($value): string {
    $value = (float) $value;
    $decimals = abs($value - round($value)) < 0.000001 ? 0 : 3;
    return number_format($value, $decimals, ',', '.');
};

$labels = [
    'initial' => 'Stok Awal',
    'in' => 'Penerimaan Barang',
    'out' => 'Pengeluaran Barang',
    'adjustment' => 'Penyesuaian Stok',
    'reversal' => 'Pembatalan Transaksi',
];

$badges = [
    'initial' => 'secondary',
    'in' => 'success',
    'out' => 'danger',
    'adjustment' => 'warning',
    'reversal' => 'dark',
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title) ?> | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .main-content {
            padding: 30px;
        }

        .report-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .report-number {
            font-size: 25px;
            font-weight: bold;
            margin-top: 8px;
            color: #1e40af;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .table th {
            background: #f8fafc;
            color: #475569;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        /* Empat kartu statistik */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .stats-grid > div {
            min-width: 0;
        }

        /* PRINT A4 LANDSCAPE */
        @page {
            size: A4 landscape;
            margin: 7mm;
        }

        @media print {

            html, body {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
                font-family: Arial, sans-serif;
                font-size: 8pt !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print {
                display: none !important;
            }

            .main-content {
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            /* Header */
            .report-header {
                margin-bottom: 8px !important;
            }

            .report-header h3 {
                font-size: 15pt !important;
                margin-bottom: 3px !important;
            }

            .report-header p {
                font-size: 8pt !important;
                margin-bottom: 0 !important;
            }

            .period-info {
                margin-bottom: 8px !important;
                font-size: 8pt !important;
            }

            /* Statistik tetap 4 kolom saat dicetak */
            .stats-grid {
                display: grid !important;
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
                gap: 8px !important;
                margin-bottom: 9px !important;
            }

            .stats-grid > div {
                width: auto !important;
                max-width: none !important;
                flex: none !important;
            }

            .report-card {
                padding: 9px !important;
                border: 1px solid #ddd !important;
                border-radius: 5px !important;
                box-shadow: none !important;
                height: auto !important;
                min-height: 0 !important;
                break-inside: avoid !important;
            }

            .report-card .text-secondary {
                font-size: 7.5pt !important;
            }

            .report-number {
                font-size: 14pt !important;
                margin-top: 4px !important;
            }

            /* Kartu tabel */
            .table-card {
                padding: 10px !important;
                margin-bottom: 9px !important;
                border: 1px solid #ddd !important;
                border-radius: 5px !important;
                box-shadow: none !important;
            }

            .table-card h5 {
                font-size: 9.5pt !important;
                margin-bottom: 6px !important;
            }

            .table-responsive {
                overflow: visible !important;
            }

            table {
                width: 100% !important;
                min-width: 0 !important;
                table-layout: fixed !important;
                border-collapse: collapse !important;
                font-size: 7pt !important;
                margin-bottom: 0 !important;
            }

            th, td {
                padding: 4px 5px !important;
                white-space: normal !important;
                overflow-wrap: anywhere !important;
                vertical-align: middle !important;
            }

            th {
                background: #f1f5f9 !important;
            }

            tr {
                break-inside: avoid !important;
            }

            .badge {
                font-size: 6.5pt !important;
                white-space: normal !important;
            }

            .footer-note {
                font-size: 7pt !important;
                margin-top: 5px !important;
            }

            /* Hindari halaman kosong akibat pemisahan elemen */
            .report-section {
                break-inside: auto;
            }

            .table-card h5 {
                break-after: avoid;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-footer-group;
            }
        }

        @media(max-width: 768px) {
            .main-content {
                padding: 15px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
</head>

<body>

<div class="main-content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3 report-header">

        <div>
            <h3 class="fw-bold mb-1">Laporan Persediaan</h3>

            <p class="text-secondary mb-0">
                Ringkasan stok dan pergerakan barang perusahaan.
            </p>
        </div>

        <div class="d-flex gap-2 no-print">

            <?php if (can('inventory', 'export')): ?>
            <a href="<?= site_url('inventory/reports/stock/export-excel') ?>" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
            <a href="<?= site_url('inventory/reports/stock/export-pdf') ?>" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
            <?php endif; ?>
            <button onclick="window.print()" class="btn btn-success">
                <i class="bi bi-printer"></i> Cetak
            </button>

            <a href="<?= site_url('inventory') ?>"
               class="btn btn-outline-secondary">
                Kembali
            </a>

        </div>

    </div>

    <!-- FILTER TANGGAL -->
    <div class="table-card mb-4 no-print">

        <h5 class="fw-bold mb-3">Filter Periode Laporan</h5>

        <form method="GET"
              action="<?= site_url('inventory/reports/stock') ?>">

            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date"
                           name="start_date"
                           class="form-control"
                           value="<?= esc($startDate) ?>"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date"
                           name="end_date"
                           class="form-control"
                           value="<?= esc($endDate) ?>"
                           required>
                </div>

                <div class="col-md-4">
                    <button class="btn btn-primary w-100">
                        Tampilkan Laporan
                    </button>
                </div>

            </div>

        </form>

    </div>

    <!-- PERIODE -->
    <div class="period-info mb-3">
        <strong>Periode:</strong>
        <?= date('d-m-Y', strtotime($startDate)) ?>
        sampai
        <?= date('d-m-Y', strtotime($endDate)) ?>
    </div>

    <!-- STATISTIK -->
    <div class="stats-grid">

        <div>
            <div class="report-card">
                <div class="text-secondary">Total Produk</div>
                <div class="report-number">
                    <?= $totalProducts ?>
                </div>
            </div>
        </div>

        <div>
            <div class="report-card">
                <div class="text-secondary">Total Stok Masuk</div>
                <div class="report-number text-success">
                    <?= $formatStock($totalIn) ?>
                </div>
            </div>
        </div>

        <div>
            <div class="report-card">
                <div class="text-secondary">Total Stok Keluar</div>
                <div class="report-number text-danger">
                    <?= $formatStock($totalOut) ?>
                </div>
            </div>
        </div>

        <div>
            <div class="report-card">
                <div class="text-secondary">Nilai Persediaan Saat Ini</div>
                <div class="report-number">
                    Rp<?= number_format($totalInventoryValue, 0, ',', '.') ?>
                </div>
            </div>
        </div>

    </div>

    <!-- RINGKASAN PER PRODUK -->
    <div class="table-card mb-3 report-section">

        <h5 class="fw-bold">
            Ringkasan Persediaan per Produk
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th style="width:4%">No.</th>
                        <th style="width:13%">Kode Produk</th>
                        <th style="width:15%">Nama Produk</th>
                        <th style="width:6%">Satuan</th>
                        <th style="width:9%">Stok Masuk</th>
                        <th style="width:9%">Stok Keluar</th>
                        <th style="width:9%">Stok Saat Ini</th>
                        <th style="width:17%">Harga Pokok Rata-rata</th>
                        <th style="width:18%">Nilai Persediaan</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($products)): ?>

                        <?php foreach ($products as $i => $product): ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td>
                                    <?= esc($product['product_code']) ?>
                                </td>

                                <td>
                                    <?= esc($product['product_name']) ?>
                                </td>

                                <td>
                                    <?= esc($product['unit_symbol']) ?>
                                </td>

                                <td class="text-success fw-semibold">
                                    <?= $formatStock($product['period_in']) ?>
                                </td>

                                <td class="text-danger fw-semibold">
                                    <?= $formatStock($product['period_out']) ?>
                                </td>

                                <td class="fw-bold">
                                    <?= $formatStock($product['current_stock']) ?>
                                </td>

                                <td>
                                    Rp<?= number_format(
                                        (float) $product['average_cost'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td class="fw-bold">
                                    Rp<?= number_format(
                                        (float) $product['inventory_value'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada produk.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- DETAIL TRANSAKSI -->
    <div class="table-card report-section">

        <h5 class="fw-bold">
            Detail Transaksi Persediaan
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th style="width:4%">No.</th>
                        <th style="width:11%">Tanggal</th>
                        <th style="width:12%">Kode Produk</th>
                        <th style="width:13%">Produk</th>
                        <th style="width:12%">Jenis Transaksi</th>
                        <th style="width:6%">Masuk</th>
                        <th style="width:6%">Keluar</th>
                        <th style="width:7%">Saldo</th>
                        <th style="width:13%">Nilai Persediaan</th>
                        <th style="width:16%">Catatan</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($movements)): ?>

                        <?php foreach ($movements as $i => $movement): ?>

                            <?php
                            $type = $movement['movement_type'];
                            $label = $labels[$type] ?? ucfirst($type);
                            $badge = $badges[$type] ?? 'secondary';
                            ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td>
                                    <?= !empty($movement['created_at'])
                                        ? date('d-m-Y H:i', strtotime($movement['created_at']))
                                        : '-' ?>
                                </td>

                                <td>
                                    <?= esc($movement['product_code']) ?>
                                </td>

                                <td>
                                    <?= esc($movement['product_name']) ?>
                                </td>

                                <td>
                                    <span class="badge bg-<?= esc($badge) ?>">
                                        <?= esc($label) ?>
                                    </span>
                                </td>

                                <td class="text-success fw-semibold">
                                    <?= $formatStock($movement['quantity_in']) ?>
                                </td>

                                <td class="text-danger fw-semibold">
                                    <?= $formatStock($movement['quantity_out']) ?>
                                </td>

                                <td class="fw-bold">
                                    <?= $formatStock($movement['balance_qty']) ?>
                                </td>

                                <td>
                                    Rp<?= number_format(
                                        (float) $movement['balance_value'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    <?= esc($movement['notes'] ?: '-') ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="10" class="text-center py-3">
                                Tidak ada transaksi pada periode ini.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- CATATAN -->
    <div class="text-secondary small mt-3 footer-note">
        * Nilai persediaan dihitung menggunakan stok saat ini
        dikalikan harga pokok rata-rata (Average Cost).
    </div>

</div>

</body>
</html>
