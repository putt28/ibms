<?php
/**
 * @var string $title
 * @var array $movements
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Riwayat Penyesuaian') ?> | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
            padding: 24px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }
        .table th {
            background: #f8fafc;
            color: #64748b;
            font-size: 13px;
            white-space: nowrap;
        }
    </style>
</head>

<body>
<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h3 class="fw-bold mb-1">Penyesuaian Stok</h3>
            <p class="text-secondary mb-0">
                Riwayat koreksi persediaan barang.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= site_url('inventory') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Inventory
            </a>

            <?php if (can('inventory', 'edit')): ?>
<a href="<?= site_url('inventory/stock-adjustments/create') ?>"
               class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Penyesuaian Baru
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

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clock-history"></i>
                Riwayat Penyesuaian
            </h5>

            <span class="badge bg-primary">
                <?= count($movements ?? []) ?> Transaksi
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Jenis</th>
                        <th>Stok Masuk</th>
                        <th>Stok Keluar</th>
                        <th>Saldo Akhir</th>
                        <th>Harga Pokok</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($movements)): ?>

                    <?php foreach ($movements as $i => $movement): ?>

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
                                <?php if ((float)$movement['quantity_in'] > 0): ?>
                                    <span class="badge bg-success">Penambahan</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Pengurangan</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-success fw-semibold">
                                <?= number_format((float)$movement['quantity_in'], 0, ',', '.') ?>
                            </td>

                            <td class="text-danger fw-semibold">
                                <?= number_format((float)$movement['quantity_out'], 0, ',', '.') ?>
                            </td>

                            <td class="fw-bold">
                                <?= number_format((float)$movement['balance_qty'], 0, ',', '.') ?>
                            </td>

                            <td>
                                Rp<?= number_format((float)$movement['unit_cost'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <?= esc($movement['notes'] ?? '-') ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-secondary"></i>
                            <p class="text-secondary mt-2 mb-0">
                                Belum ada riwayat penyesuaian stok.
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
