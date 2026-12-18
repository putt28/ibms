<?php
/**
 * @var string $title
 * @var array $productStats
 * @var array $purchaseStats
 * @var array $salesStats
 */

$title = $title ?? 'Reports Owner';
$productStats = $productStats ?? [];
$purchaseStats = $purchaseStats ?? [];
$salesStats = $salesStats ?? [];

$totalProducts = (int) ($productStats['total_products'] ?? 0);
$totalStock = (float) ($productStats['total_stock'] ?? 0);
$inventoryValue = (float) ($productStats['inventory_value'] ?? 0);

$totalPurchases = (int) ($purchaseStats['total_purchases'] ?? 0);
$totalPurchaseValue = (float) ($purchaseStats['total_purchase_value'] ?? 0);

$totalSales = (int) ($salesStats['total_sales'] ?? 0);
$totalSalesValue = (float) ($salesStats['total_sales_value'] ?? 0);
$totalPayments = (float) ($salesStats['total_payments'] ?? 0);
$totalReceivables = (float) ($salesStats['total_receivables'] ?? 0);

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

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            height: 100%;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #e8efff;
            color: #2563eb;
            border-radius: 10px;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 24px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .stat-label {
            font-size: 13px;
            color: #64748b;
            margin-top: 5px;
        }

        .report-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            height: 100%;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .report-icon {
            font-size: 30px;
            color: #2563eb;
            margin-bottom: 15px;
        }

        .report-card h5 {
            font-weight: bold;
        }

        .report-card p {
            color: #64748b;
            min-height: 48px;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
            }

            .stat-number {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

<div class="main-content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-bar-chart-line"></i>
                Reports Owner
            </h3>

            <p class="text-secondary mb-0">
                Ringkasan laporan operasional perusahaan.
            </p>
        </div>

        <a href="<?= site_url('dashboard') ?>"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali ke Dashboard

        </a>

    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- INVENTORY -->
    <h5 class="fw-bold mb-3">
        <i class="bi bi-box-seam text-primary"></i>
        Ringkasan Inventory
    </h5>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <div class="stat-number">
                    <?= number_format($totalProducts, 0, ',', '.') ?>
                </div>

                <div class="stat-label">
                    Total Produk Terdaftar
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-boxes"></i>
                </div>

                <div class="stat-number">
                    <?= $formatStock($totalStock) ?>
                </div>

                <div class="stat-label">
                    Total Stok Saat Ini
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div class="stat-number">
                    <?= $rupiah($inventoryValue) ?>
                </div>

                <div class="stat-label">
                    Nilai Persediaan Saat Ini
                </div>

            </div>
        </div>

    </div>

    <!-- PURCHASING -->
    <h5 class="fw-bold mb-3">
        <i class="bi bi-cart-check text-primary"></i>
        Ringkasan Purchasing
    </h5>

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-cart-check"></i>
                </div>

                <div class="stat-number">
                    <?= number_format($totalPurchases, 0, ',', '.') ?>
                </div>

                <div class="stat-label">
                    Total Purchase Order Aktif
                </div>

            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div class="stat-number">
                    <?= $rupiah($totalPurchaseValue) ?>
                </div>

                <div class="stat-label">
                    Total Nilai Purchase Order
                </div>

            </div>
        </div>

    </div>

    <!-- SALES -->
    <h5 class="fw-bold mb-3">
        <i class="bi bi-receipt text-primary"></i>
        Ringkasan Sales
    </h5>

    <div class="row g-3 mb-4">

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <div class="stat-number">
                    <?= number_format($totalSales, 0, ',', '.') ?>
                </div>

                <div class="stat-label">
                    Total Transaksi Penjualan
                </div>

            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>

                <div class="stat-number">
                    <?= $rupiah($totalSalesValue) ?>
                </div>

                <div class="stat-label">
                    Total Nilai Penjualan
                </div>

            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-cash-coin"></i>
                </div>

                <div class="stat-number text-success">
                    <?= $rupiah($totalPayments) ?>
                </div>

                <div class="stat-label">
                    Total Pembayaran Penjualan
                </div>

            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>

                <div class="stat-number text-danger">
                    <?= $rupiah($totalReceivables) ?>
                </div>

                <div class="stat-label">
                    Total Piutang Pelanggan
                </div>

            </div>
        </div>

    </div>

    <!-- DAFTAR LAPORAN -->
    <h5 class="fw-bold mb-3">
        <i class="bi bi-file-earmark-bar-graph text-primary"></i>
        Daftar Laporan
    </h5>

    <div class="row g-3">

        <!-- LAPORAN INVENTORY -->
        <div class="col-md-4">

            <div class="report-card">

                <div class="report-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <h5>Laporan Inventory</h5>

                <p>
                    Lihat stok masuk, stok keluar, saldo produk,
                    dan nilai persediaan perusahaan.
                </p>

                <a href="<?= site_url('reports/inventory') ?>"
                   class="btn btn-outline-primary w-100">

                    <i class="bi bi-eye"></i>
                    Lihat Laporan

                </a>

            </div>

        </div>

        <!-- LAPORAN PURCHASING -->
        <div class="col-md-4">

            <div class="report-card">

                <div class="report-icon">
                    <i class="bi bi-cart-check"></i>
                </div>

                <h5>Laporan Purchasing</h5>

                <p>
                    Lihat Purchase Order, nilai pembelian,
                    supplier, serta status pesanan.
                </p>

                <a href="<?= site_url('reports/purchasing') ?>"
                   class="btn btn-outline-primary w-100">

                    <i class="bi bi-eye"></i>
                    Lihat Laporan

                </a>

            </div>

        </div>

        <!-- LAPORAN SALES -->
        <div class="col-md-4">

            <div class="report-card">

                <div class="report-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <h5>Laporan Sales</h5>

                <p>
                    Lihat transaksi penjualan, pembayaran,
                    diskon, dan piutang pelanggan.
                </p>

                <a href="<?= site_url('reports/sales') ?>"
                   class="btn btn-outline-primary w-100">

                    <i class="bi bi-eye"></i>
                    Lihat Laporan

                </a>

            </div>

        </div>

    </div>

    <!-- INFORMASI -->
    <div class="alert alert-info mt-4 mb-0">
        <i class="bi bi-info-circle"></i>
        Statistik halaman ini menampilkan akumulasi data transaksi
        yang tersimpan di database. Nilai persediaan menggunakan
        stok saat ini dan harga pokok rata-rata (Average Cost).
        Nilai Purchase Order bukan berarti seluruhnya sudah dibayar.
    </div>

</div>

</body>
</html>
