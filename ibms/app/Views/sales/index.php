<?php
/**
 * @var array $sales
 * @var array $stats
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sales Management | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background:#f4f6fa; font-family:Arial,sans-serif; }
        .main-content { padding:30px; }
        .stat-card,.content-card {
            background:white;
            border:0;
            border-radius:13px;
            padding:22px;
            height:100%;
            box-shadow:0 3px 15px rgba(0,0,0,.04);
        }
        .stat-number {
            font-size:25px;
            font-weight:bold;
            color:#1e40af;
        }
        .table th {
            background:#f8fafc;
            color:#64748b;
            white-space:nowrap;
            font-size:13px;
        }
    </style>
</head>

<body>
<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h3 class="fw-bold">Sales Management</h3>
            <p class="text-secondary mb-0">
                Kelola transaksi dan penjualan perusahaan.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            <a href="<?= site_url('dashboard') ?>"
            class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
                Dashboard
            </a>

            <a href="<?= site_url('sales/customers') ?>"
            class="btn btn-outline-primary">
                <i class="bi bi-people"></i>
                Pelanggan
            </a>

            <?php if (can('sales', 'create')): ?>
<a href="<?= site_url('sales/create') ?>"
            class="btn btn-primary">
                <i class="bi bi-plus-lg"></i>
                Transaksi Baru
            </a>
<?php endif; ?>

        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary">Total Transaksi</p>
                <div class="stat-number">
                    <?= number_format((int)($stats['total_transactions'] ?? 0),0,',','.') ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary">Total Penjualan</p>
                <div class="stat-number">
                    Rp<?= number_format((float)($stats['total_sales'] ?? 0),0,',','.') ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary">Total Pembayaran</p>
                <div class="stat-number text-success">
                    Rp<?= number_format((float)($stats['total_paid'] ?? 0),0,',','.') ?>
                </div>
            </div>
        </div>

    </div>

    <div class="content-card">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-receipt"></i>
            Riwayat Penjualan
        </h5>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Dibayar</th>
                        <th>Status Pembayaran</th>
                        <th>Status Transaksi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($sales)): ?>

                    <?php foreach ($sales as $i => $sale): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <strong><?= esc($sale['invoice_number']) ?></strong>
                            </td>

                            <td>
                                <?= date('d-m-Y H:i',strtotime($sale['sale_date'])) ?>
                            </td>

                            <td><?= esc($sale['customer_name']) ?></td>

                            <td>
                                Rp<?= number_format((float)$sale['grand_total'],0,',','.') ?>
                            </td>

                            <td>
                                Rp<?= number_format((float)$sale['paid_amount'],0,',','.') ?>
                            </td>

                            <td>
                                <?php
                                $colors = [
                                    'paid' => 'success',
                                    'partial' => 'warning',
                                    'unpaid' => 'danger'
                                ];
                                $status = $sale['payment_status'];
                                ?>
                                <span class="badge bg-<?= $colors[$status] ?? 'secondary' ?>">
                                    <?= strtoupper(esc($status)) ?>
                                </span>
                            </td>

                            <td>
                                <span class="badge <?= $sale['status'] === 'completed' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= strtoupper(esc($sale['status'])) ?>
                                </span>
                            </td>

                            <td>
                                <a href="<?= site_url('sales/detail/'.$sale['id']) ?>"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="bi bi-receipt fs-1 text-secondary"></i>
                            <p class="text-secondary mt-2">
                                Belum ada transaksi penjualan.
                            </p>
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
