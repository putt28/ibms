<?php
/**
 * @var string $title
 * @var string $startDate
 * @var string $endDate
 * @var array $purchases
 * @var int $totalPurchases
 * @var float $totalPurchaseValue
 */

$title = $title ?? 'Laporan Pembelian';
$purchases = $purchases ?? [];
$startDate = $startDate ?? date('Y-m-01');
$endDate = $endDate ?? date('Y-m-d');
$totalPurchases = (int) ($totalPurchases ?? 0);
$totalPurchaseValue = (float) ($totalPurchaseValue ?? 0);

$rupiah = static function ($value): string {
    return 'Rp' . number_format((float) $value, 0, ',', '.');
};

$statusLabels = [
    'draft' => 'Draft',
    'ordered' => 'Dipesan',
    'partially_received' => 'Diterima Sebagian',
    'received' => 'Selesai Diterima',
    'cancelled' => 'Dibatalkan',
];

$statusColors = [
    'draft' => 'secondary',
    'ordered' => 'primary',
    'partially_received' => 'warning',
    'received' => 'success',
    'cancelled' => 'danger',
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

        .content-card {
            background: #fff;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .summary-number {
            font-size: 25px;
            font-weight: bold;
            margin-top: 8px;
        }

        .table th {
            background: #f8fafc;
            white-space: nowrap;
        }

        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        @media print {
            body { background: white !important; font-size: 9pt; }
            .no-print { display: none !important; }
            .main-content { padding: 0 !important; }
            .row { display: flex !important; flex-wrap: nowrap !important; }
            .summary-column { width: 50% !important; }
            .content-card {
                box-shadow: none !important;
                border: 1px solid #ddd;
                padding: 12px !important;
            }
            .table-responsive { overflow: visible !important; }
            table { font-size: 8pt !important; }
            th,td {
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
            <h3 class="fw-bold mb-1">Laporan Purchasing</h3>
            <p class="text-secondary mb-0">
                Ringkasan Purchase Order dan supplier.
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

    <div class="content-card mb-4 no-print">
        <h5 class="fw-bold mb-3">Filter Periode</h5>

        <form method="GET" action="<?= site_url('reports/purchasing') ?>">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date"
                           name="start_date"
                           value="<?= esc($startDate) ?>"
                           class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date"
                           name="end_date"
                           value="<?= esc($endDate) ?>"
                           class="form-control" required>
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
        <strong>Periode:</strong>
        <?= esc(date('d-m-Y', strtotime($startDate))) ?>
        sampai
        <?= esc(date('d-m-Y', strtotime($endDate))) ?>
    </p>

    <div class="row g-3 mb-4">
        <div class="col-md-6 summary-column">
            <div class="content-card h-100">
                <div class="text-secondary">Jumlah Purchase Order</div>
                <div class="summary-number">
                    <?= number_format($totalPurchases, 0, ',', '.') ?>
                </div>
            </div>
        </div>

        <div class="col-md-6 summary-column">
            <div class="content-card h-100">
                <div class="text-secondary">Nilai PO Selain Dibatalkan</div>
                <div class="summary-number">
                    <?= $rupiah($totalPurchaseValue) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="content-card">
        <h5 class="fw-bold mb-3">Daftar Purchase Order</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor PO</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Total Pembelian</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($purchases)): ?>
                    <?php foreach ($purchases as $i => $purchase): ?>
                        <?php $status = $purchase['status']; ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <strong><?= esc($purchase['po_number']) ?></strong>
                            </td>

                            <td>
                                <?= esc(date('d-m-Y', strtotime($purchase['order_date']))) ?>
                            </td>

                            <td><?= esc($purchase['supplier_name']) ?></td>

                            <td class="fw-semibold">
                                <?= $rupiah($purchase['total_amount']) ?>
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
                        <td colspan="6" class="text-center text-secondary py-4">
                            Belum ada Purchase Order pada periode ini.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="small text-secondary mb-0">
            Jumlah PO termasuk seluruh status dalam periode yang dipilih.
            Nilai pembelian mengecualikan PO berstatus dibatalkan.
            Nilai PO tidak menunjukkan jumlah yang telah dibayar ke supplier.
        </p>
    </div>

</div>
</body>
</html>
