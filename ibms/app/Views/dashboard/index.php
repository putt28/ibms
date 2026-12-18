<?php

$title = $title ?? 'Dashboard';
$menus = $menus ?? [];
$fullName = $fullName ?? 'Pengguna';
$role = $role ?? '';

// visibility is driven by the permissions of the logged-in user
$showInventory = can('inventory');
$showPurchasing = can('purchasing');
$showSales = can('sales') || can('finance') || can('reports');
$showHRD = can('employees') || can('payroll');
$companyName = $companyName ?? company_name();

// Data Inventory
$totalProducts = $totalProducts ?? 0;
$totalStock = $totalStock ?? 0;
$inventoryValue = $inventoryValue ?? 0;
$lowStock = $lowStock ?? 0;

// Data Purchasing
$totalPurchases = $totalPurchases ?? 0;
$recentPurchases = $recentPurchases ?? [];

// Data Sales
$totalSalesTransactions = $totalSalesTransactions ?? 0;
$totalSalesAmount = $totalSalesAmount ?? 0;
$totalPayments = $totalPayments ?? 0;
$totalReceivables = $totalReceivables ?? 0;
$recentSales = $recentSales ?? [];

// Data HRD dan Payroll
$totalEmployees = $totalEmployees ?? 0;
$finalizedPayrollCount = $finalizedPayrollCount ?? 0;
$finalizedPayrollAmount = $finalizedPayrollAmount ?? 0;
$payrollMonth = $payrollMonth ?? (int) date('n');
$payrollYear = $payrollYear ?? (int) date('Y');

$formatMoney = static function ($value): string {
    return 'Rp' . number_format(
        (float) $value, 0, ',', '.'
    );
};

$formatStock = static function ($value): string {
    $value = (float) $value;
    $decimals = abs($value - round($value)) < 0.000001
        ? 0 : 3;

    return number_format(
        $value, $decimals, ',', '.'
    );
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

$paymentLabels = [
    'paid' => 'Lunas',
    'partial' => 'Sebagian',
    'unpaid' => 'Belum Dibayar',
];

$paymentColors = [
    'paid' => 'success',
    'partial' => 'warning',
    'unpaid' => 'danger',
];

// Kartu statistik sesuai role
$stats = [];

if ($showInventory) {
    $stats[] = [
        'Produk Terdaftar',
        number_format($totalProducts, 0, ',', '.'),
        'bi-box-seam',
        ''
    ];

    $stats[] = [
        'Total Stok',
        $formatStock($totalStock),
        'bi-boxes',
        ''
    ];

    $stats[] = [
        'Nilai Persediaan',
        $formatMoney($inventoryValue),
        'bi-cash-stack',
        ''
    ];

    $stats[] = [
        'Produk Stok Menipis',
        number_format($lowStock, 0, ',', '.'),
        'bi-exclamation-triangle',
        'text-danger'
    ];
}

if ($showPurchasing) {
    $stats[] = [
        'Total Purchase Order',
        number_format($totalPurchases, 0, ',', '.'),
        'bi-cart-check',
        ''
    ];
}

if ($showSales) {
    $stats[] = [
        'Total Transaksi Penjualan',
        number_format($totalSalesTransactions, 0, ',', '.'),
        'bi-receipt',
        ''
    ];

    $stats[] = [
        'Total Penjualan',
        $formatMoney($totalSalesAmount),
        'bi-graph-up-arrow',
        ''
    ];

    $stats[] = [
        'Pembayaran Diterima',
        $formatMoney($totalPayments),
        'bi-cash-coin',
        'text-success'
    ];

    $stats[] = [
        'Piutang Pelanggan',
        $formatMoney($totalReceivables),
        'bi-hourglass-split',
        'text-danger'
    ];
}

if ($showHRD) {
    $stats[] = [
        'Karyawan Aktif',
        number_format($totalEmployees, 0, ',', '.'),
        'bi-people',
        ''
    ];

    $stats[] = [
        'Payroll Final Bulan Ini',
        number_format($finalizedPayrollCount, 0, ',', '.'),
        'bi-file-earmark-check',
        ''
    ];

    $stats[] = [
        'Total Gaji Final Bulan Ini',
        $formatMoney($finalizedPayrollAmount),
        'bi-wallet2',
        'text-success'
    ];
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= esc($title) ?> | IBMS</title>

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

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            background: #172554;
            color: white;
            padding: 25px 18px;
            overflow-y: auto;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 11px;
            text-transform: uppercase;
            margin: 20px 10px 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar a.disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .main-content {
            margin-left: 255px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 13px;
            padding: 23px;
            height: 100%;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #e8efff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-number {
            font-size: 25px;
            font-weight: bold;
            margin-top: 12px;
            overflow-wrap: anywhere;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .table th {
            background: #f8fafc;
            color: #64748b;
            font-size: 13px;
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <i class="bi bi-buildings"></i> IBMS.
    </div>
    <?php if (!empty($companyName)): ?>
        <div class="px-3 pb-2 small text-white-50 text-truncate"
             title="<?= esc($companyName) ?>">
            <?= esc($companyName) ?>
        </div>
    <?php endif; ?>

    <div class="menu-title">Main Menu</div>

    <?php foreach ($menus as $key => $item): ?>

        <?php $ready = $item['ready'] ?? false; ?>

        <?php if ($ready): ?>

            <a href="<?= site_url($item['url']) ?>"
               class="<?= $key === 'dashboard' ? 'active' : '' ?>">

                <i class="bi <?= esc($item['icon']) ?>"></i>
                <?= esc($item['label']) ?>

            </a>

        <?php else: ?>

            <a href="#"
               class="disabled"
               onclick="return false;"
               title="Modul sedang dalam pengembangan">

                <i class="bi <?= esc($item['icon']) ?>"></i>
                <?= esc($item['label']) ?>

                <span class="ms-auto small">Soon</span>

            </a>

        <?php endif; ?>

    <?php endforeach; ?>

    <hr class="border-secondary">

    <form action="<?= site_url('logout') ?>"
          method="POST">

        <?= csrf_field() ?>

        <button type="submit"
                class="btn btn-outline-light w-100">

            <i class="bi bi-box-arrow-right"></i>
            Logout

        </button>

    </form>

</aside>

<!-- MAIN CONTENT -->
<main class="main-content">

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between
                align-items-center flex-wrap gap-3">

        <div>
            <h4 class="fw-bold mb-1">
                Dashboard
            </h4>

            <small class="text-secondary">
                Ringkasan sesuai hak akses pengguna
            </small>
        </div>

        <div class="text-end">

            <strong><?= esc($fullName) ?></strong>

            <br>

            <span class="badge bg-primary">
                <?= esc($role) ?>
            </span>

        </div>

    </div>

    <!-- WELCOME -->
    <div class="alert alert-primary border-0">

        <i class="bi bi-info-circle"></i>

        Selamat datang,
        <strong><?= esc($fullName) ?></strong>!

        Anda login sebagai <?= esc($role) ?>.

    </div>

    <!-- STATISTICS -->
    <?php if (!empty($stats)): ?>

        <div class="row g-3">

            <?php foreach ($stats as $stat): ?>

                <div class="col-md-6 col-xl-3">

                    <div class="stat-card">

                        <div class="stat-icon">
                            <i class="bi <?= esc($stat[2]) ?>"></i>
                        </div>

                        <div class="stat-number <?= esc($stat[3]) ?>">
                            <?= esc($stat[1]) ?>
                        </div>

                        <div class="text-secondary small">
                            <?= esc($stat[0]) ?>
                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <!-- PURCHASING -->
    <?php if ($showPurchasing): ?>

        <div class="content-card mt-4">

            <div class="d-flex justify-content-between
                        align-items-center mb-3 flex-wrap gap-2">

                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-clock-history"></i>
                        Aktivitas Purchasing
                    </h5>

                    <small class="text-secondary">
                        Lima Purchase Order terbaru.
                    </small>
                </div>

                <a href="<?= site_url('purchasing') ?>"
                   class="btn btn-outline-primary btn-sm">

                    Lihat Semua
                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor PO</th>
                            <th>Supplier</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($recentPurchases)): ?>

                        <?php foreach ($recentPurchases as $i => $purchase): ?>

                            <?php
                            $status = $purchase['status'];
                            ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td>
                                    <strong>
                                        <?= esc($purchase['po_number']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= esc($purchase['supplier_name']) ?>
                                </td>

                                <td>
                                    <?= esc($purchase['order_date']) ?>
                                </td>

                                <td>
                                    <?= $formatMoney(
                                        $purchase['total_amount']
                                    ) ?>
                                </td>

                                <td>
                                    <span class="badge bg-<?= esc(
                                        $statusColors[$status]
                                        ?? 'secondary'
                                    ) ?>">
                                        <?= esc(
                                            $statusLabels[$status]
                                            ?? $status
                                        ) ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6"
                                class="text-center text-secondary py-4">
                                Belum ada aktivitas Purchase Order.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    <?php endif; ?>

    <!-- AKTIVITAS PENJUALAN -->
    <?php if (can('sales')): ?>

        <div class="content-card mt-4">

            <div class="d-flex justify-content-between
                        align-items-center mb-3 flex-wrap gap-2">

                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-receipt"></i>
                        Aktivitas Penjualan
                    </h5>

                    <small class="text-secondary">
                        Lima transaksi penjualan terbaru.
                    </small>
                </div>

                <a href="<?= site_url('sales') ?>"
                   class="btn btn-outline-primary btn-sm">

                    Lihat Semua
                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($recentSales)): ?>

                        <?php foreach ($recentSales as $i => $sale): ?>

                            <?php
                            $paymentStatus = $sale['payment_status'];
                            ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td>
                                    <strong>
                                        <?= esc($sale['invoice_number']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= esc($sale['customer_name']) ?>
                                </td>

                                <td>
                                    <?= date(
                                        'd-m-Y',
                                        strtotime($sale['sale_date'])
                                    ) ?>
                                </td>

                                <td>
                                    <?= $formatMoney(
                                        $sale['grand_total']
                                    ) ?>
                                </td>

                                <td>
                                    <span class="badge bg-<?= esc(
                                        $paymentColors[$paymentStatus]
                                        ?? 'secondary'
                                    ) ?>">
                                        <?= esc(
                                            $paymentLabels[$paymentStatus]
                                            ?? $paymentStatus
                                        ) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6"
                                class="text-center text-secondary py-4">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    <?php endif; ?>

    <!-- HRD & PAYROLL -->
    <?php if ($showHRD): ?>

        <div class="content-card mt-4">

            <h5 class="fw-bold mb-2">
                <i class="bi bi-people"></i>
                HRD & Payroll
            </h5>

            <p class="text-secondary mb-3">
                Ringkasan karyawan aktif dan penggajian
                periode <?= (int) $payrollMonth ?> /
                <?= (int) $payrollYear ?>.
            </p>

            <div class="d-flex flex-wrap gap-2">

                <a href="<?= site_url('employees') ?>"
                   class="btn btn-outline-primary">

                    <i class="bi bi-people"></i>
                    Employees

                </a>

                <a href="<?= site_url('attendance') ?>"
                   class="btn btn-outline-primary">

                    <i class="bi bi-calendar-check"></i>
                    Attendance

                </a>

                <a href="<?= site_url('payroll') ?>"
                   class="btn btn-outline-success">

                    <i class="bi bi-wallet2"></i>
                    Payroll

                </a>

            </div>

        </div>

    <?php endif; ?>

    <!-- INFORMASI DASHBOARD -->
    <div class="content-card mt-4">

        <h5 class="fw-bold mb-2">
            <i class="bi bi-info-circle"></i>
            Informasi Dashboard
        </h5>

        <p class="text-secondary mb-0">
            Informasi yang ditampilkan disesuaikan
            dengan role pengguna. Data statistik
            diperoleh dari transaksi yang tersimpan
            pada database IBMS.
        </p>

    </div>

</main>

</body>
</html>
