<?php
/**
 * @var string $title
 * @var string $startDate
 * @var string $endDate
 * @var array $sales
 * @var int $totalTransactions
 * @var float $totalSales
 * @var float $totalPayments
 * @var float $totalReceivables
 */

$title = $title ?? 'Laporan Penjualan';
$sales = $sales ?? [];
$startDate = $startDate ?? date('Y-m-01');
$endDate = $endDate ?? date('Y-m-d');

$totalTransactions = (int) ($totalTransactions ?? 0);
$totalSales = (float) ($totalSales ?? 0);
$totalPayments = (float) ($totalPayments ?? 0);
$totalReceivables = (float) ($totalReceivables ?? 0);

$rupiah = static function ($value): string {
    return 'Rp' . number_format((float) $value, 0, ',', '.');
};

$statusLabels = [
    'paid' => 'Lunas',
    'partial' => 'Sebagian',
    'unpaid' => 'Belum Dibayar',
];

$statusColors = [
    'paid' => 'success',
    'partial' => 'warning',
    'unpaid' => 'danger',
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .main-content {
            padding: 30px;
        }

        .summary-card, .table-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .summary-card {
            height: 100%;
        }

        .summary-number {
            font-size: 23px;
            font-weight: 700;
            margin-top: 8px;
            overflow-wrap: anywhere;
        }

        .table th {
            background: #f8fafc;
            white-space: nowrap;
            font-size: 13px;
        }

        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        @media print {
            body { background: #fff !important; font-size: 9pt; }
            .no-print { display: none !important; }
            .main-content { padding: 0 !important; }
            .row { display: flex !important; flex-wrap: nowrap !important; }
            .summary-column { width: 25% !important; }
            .summary-card, .table-card {
                box-shadow: none !important;
                border: 1px solid #ddd;
                padding: 10px !important;
            }
            .summary-number { font-size: 14pt !important; }
            .table-responsive { overflow: visible !important; }
            table { font-size: 8pt !important; }
            th, td {
                padding: 5px !important;
                white-space: normal !important;
                overflow-wrap: anywhere;
            }
            thead { display: table-header-group; }
            tr { break-inside: avoid; }
        }
    </style>
</head>
<body>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Laporan Penjualan</h3>
            <p class="text-secondary mb-0">
                Ringkasan transaksi penjualan dan piutang pelanggan.
            </p>
        </div>

        <div class="d-flex gap-2 no-print">
            <button type="button" onclick="window.print()" class="btn btn-success">
                <i class="bi bi-printer"></i> Cetak / PDF
            </button>

            <a href="<?= site_url('reports') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Reports
            </a>
        </div>
    </div>

    <div class="table-card mb-4 no-print">
        <h5 class="fw-bold mb-3">Filter Periode</h5>

        <form method="GET" action="<?= site_url('reports/sales') ?>">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date" name="start_date" class="form-control"
                           value="<?= esc($startDate) ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control"
                           value="<?= esc($endDate) ?>" required>
                </div>

                <div class="col-md-4">
                    <button class="btn btn-primary w-100">
                        Tampilkan Laporan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <p>
        <strong>Periode Penjualan:</strong>
        <?= esc(date('d-m-Y', strtotime($startDate))) ?>
        sampai
        <?= esc(date('d-m-Y', strtotime($endDate))) ?>
    </p>

    <div class="row g-3 mb-4">

        <div class="col-md-3 summary-column">
            <div class="summary-card">
                <div class="text-secondary small">Total Transaksi</div>
                <div class="summary-number">
                    <?= number_format($totalTransactions, 0, ',', '.') ?>
                </div>
            </div>
        </div>

        <div class="col-md-3 summary-column">
            <div class="summary-card">
                <div class="text-secondary small">Total Penjualan</div>
                <div class="summary-number">
                    <?= $rupiah($totalSales) ?>
                </div>
            </div>
        </div>

        <div class="col-md-3 summary-column">
            <div class="summary-card">
                <div class="text-secondary small">Sudah Dibayar</div>
                <div class="summary-number text-success">
                    <?= $rupiah($totalPayments) ?>
                </div>
            </div>
        </div>

        <div class="col-md-3 summary-column">
            <div class="summary-card">
                <div class="text-secondary small">Sisa Piutang</div>
                <div class="summary-number text-danger">
                    <?= $rupiah($totalReceivables) ?>
                </div>
            </div>
        </div>

    </div>

    <div class="table-card">
        <h5 class="fw-bold mb-3">Detail Penjualan</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Subtotal</th>
                        <th>Diskon</th>
                        <th>Total</th>
                        <th>Dibayar</th>
                        <th>Sisa</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($sales)): ?>
                    <?php foreach ($sales as $i => $sale): ?>
                        <?php
                        $remaining = max(
                            0,
                            (float) $sale['grand_total']
                            - (float) $sale['paid_amount']
                        );
                        $status = $sale['payment_status'];
                        ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <strong><?= esc($sale['invoice_number']) ?></strong>
                            </td>
                            <td>
                                <?= esc(date('d-m-Y', strtotime($sale['sale_date']))) ?>
                            </td>
                            <td><?= esc($sale['customer_name']) ?></td>
                            <td><?= $rupiah($sale['subtotal']) ?></td>
                            <td><?= $rupiah($sale['discount']) ?></td>
                            <td class="fw-bold">
                                <?= $rupiah($sale['grand_total']) ?>
                            </td>
                            <td class="text-success">
                                <?= $rupiah($sale['paid_amount']) ?>
                            </td>
                            <td class="text-danger">
                                <?= $rupiah($remaining) ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= esc($statusColors[$status] ?? 'secondary') ?>">
                                    <?= esc($statusLabels[$status] ?? $status) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center text-secondary py-4">
                            Belum ada transaksi penjualan pada periode ini.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="small text-secondary mb-0">
            Catatan: pembayaran dan piutang di atas merupakan saldo terkini
            dari transaksi yang tanggal penjualannya berada dalam periode filter,
            bukan arus kas yang diterima khusus selama periode tersebut.
        </p>
    </div>

</div>
</body>
</html>
