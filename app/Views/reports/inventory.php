<?php
/**
 * @var string $title
 * @var string $startDate
 * @var string $endDate
 * @var array $products
 * @var int $totalProducts
 * @var float $totalStock
 * @var float $totalValue
 * @var float $totalIn
 * @var float $totalOut
 */

$title = $title ?? 'Laporan Inventory';
$products = $products ?? [];
$startDate = $startDate ?? date('Y-m-01');
$endDate = $endDate ?? date('Y-m-d');

$totalProducts = (int) ($totalProducts ?? 0);
$totalStock = (float) ($totalStock ?? 0);
$totalValue = (float) ($totalValue ?? 0);
$totalIn = (float) ($totalIn ?? 0);
$totalOut = (float) ($totalOut ?? 0);

$formatStock = static function ($value): string {
    $value = (float) $value;
    $decimals = abs($value - round($value)) < 0.000001 ? 0 : 3;
    return number_format($value, $decimals, ',', '.');
};

$rupiah = static function ($value): string {
    return 'Rp' . number_format((float) $value, 0, ',', '.');
};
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
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .summary-number {
            font-size: 22px;
            font-weight: bold;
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
            margin: 8mm;
        }

        @media print {
            body { background: white !important; font-size: 8pt; }
            .no-print { display: none !important; }
            .main-content { padding: 0 !important; }
            .row { display: flex !important; flex-wrap: nowrap !important; }
            .summary-column { width: 20% !important; }
            .content-card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                padding: 9px !important;
            }
            .summary-number { font-size: 12pt !important; }
            .table-responsive { overflow: visible !important; }
            table {
                width: 100% !important;
                table-layout: fixed !important;
                font-size: 7pt !important;
            }
            th, td {
                padding: 4px !important;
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
            <h3 class="fw-bold mb-1">Laporan Inventory</h3>
            <p class="text-secondary mb-0">
                Ringkasan stok dan nilai persediaan perusahaan.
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

        <form method="GET" action="<?= site_url('reports/inventory') ?>">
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
        <strong>Periode Pergerakan:</strong>
        <?= esc(date('d-m-Y', strtotime($startDate))) ?>
        sampai
        <?= esc(date('d-m-Y', strtotime($endDate))) ?>
    </p>

    <div class="row g-3 mb-4">

        <div class="col summary-column">
            <div class="content-card h-100">
                <div class="text-secondary small">Total Produk</div>
                <div class="summary-number">
                    <?= $totalProducts ?>
                </div>
            </div>
        </div>

        <div class="col summary-column">
            <div class="content-card h-100">
                <div class="text-secondary small">Stok Masuk</div>
                <div class="summary-number text-success">
                    <?= $formatStock($totalIn) ?>
                </div>
            </div>
        </div>

        <div class="col summary-column">
            <div class="content-card h-100">
                <div class="text-secondary small">Stok Keluar</div>
                <div class="summary-number text-danger">
                    <?= $formatStock($totalOut) ?>
                </div>
            </div>
        </div>

        <div class="col summary-column">
            <div class="content-card h-100">
                <div class="text-secondary small">Stok Saat Ini</div>
                <div class="summary-number">
                    <?= $formatStock($totalStock) ?>
                </div>
            </div>
        </div>

        <div class="col summary-column">
            <div class="content-card h-100">
                <div class="text-secondary small">Nilai Persediaan</div>
                <div class="summary-number">
                    <?= $rupiah($totalValue) ?>
                </div>
            </div>
        </div>

    </div>

    <div class="content-card">
        <h5 class="fw-bold mb-3">Ringkasan Persediaan per Produk</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Satuan</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Stok Saat Ini</th>
                        <th>Average Cost</th>
                        <th>Nilai Persediaan</th>
                        <th>Status Stok</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $i => $product): ?>
                        <?php
                        $lowStock =
                            (float) $product['current_stock']
                            <= (float) $product['minimum_stock'];
                        ?>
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

                            <td class="text-success">
                                <?= $formatStock($product['period_in']) ?>
                            </td>

                            <td class="text-danger">
                                <?= $formatStock($product['period_out']) ?>
                            </td>

                            <td class="fw-bold">
                                <?= $formatStock($product['current_stock']) ?>
                            </td>

                            <td>
                                <?= $rupiah($product['average_cost']) ?>
                            </td>

                            <td class="fw-bold">
                                <?= $rupiah($product['inventory_value']) ?>
                            </td>

                            <td>
                                <?php if ($lowStock): ?>
                                    <span class="badge bg-danger">
                                        Stok Menipis
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success">
                                        Tersedia
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center text-secondary py-4">
                            Belum ada data produk.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>

            </table>
        </div>

        <p class="text-secondary small mb-0">
            * Stok masuk dan keluar mengikuti periode yang dipilih.
            Stok saat ini serta nilai persediaan merupakan saldo terkini.
            Metode penilaian menggunakan Average Cost.
        </p>
    </div>

</div>
</body>
</html>
