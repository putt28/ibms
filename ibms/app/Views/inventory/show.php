<?php
/**
 * @var array $product
 * @var array $movements
 */

$formatStock = static function ($value): string {
    $value = (float) $value;

    $decimals = abs($value - round($value)) < 0.000001 ? 0 : 3;

    return number_format($value, $decimals, ',', '.');
};

$movementLabels = [
    'initial' => 'Stok Awal',
    'in'      => 'Penerimaan Barang',
    'out'     => 'Pengeluaran Barang',
];

$movementBadges = [
    'initial' => 'bg-secondary',
    'in'      => 'bg-success',
    'out'     => 'bg-danger',
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Produk | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .main-content {
            padding: 30px;
        }

        .detail-card {
            background: white;
            border: 0;
            border-radius: 14px;
            padding: 28px;
        }

        .detail-label {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: 600;
            font-size: 16px;
        }

        .stock-value {
            color: #2563eb;
            font-size: 25px;
            font-weight: bold;
        }

        .table th {
            background: #f8fafc;
            color: #475569;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }
    </style>
</head>

<body>

<div class="main-content">

    <div class="detail-card shadow-sm">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h3 class="fw-bold">Detail Produk</h3>
                <p class="text-secondary mb-0">
                    Informasi dan riwayat persediaan.
                </p>
            </div>

            <a href="<?= site_url('inventory') ?>"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>

        <hr>

        <!-- INFORMASI PRODUK -->
        <div class="row g-4">

            <div class="col-md-6">
                <div class="detail-label">Kode Produk</div>
                <div class="detail-value">
                    <?= esc($product['product_code']) ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Nama Produk</div>
                <div class="detail-value">
                    <?= esc($product['product_name']) ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Kategori</div>
                <div class="detail-value">
                    <?= esc($product['category_name']) ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Satuan</div>
                <div class="detail-value">
                    <?= esc($product['unit_symbol']) ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Stok Tersedia</div>
                <div class="detail-value">
                    <?= $formatStock($product['current_stock']) ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Minimum Stok</div>
                <div class="detail-value">
                    <?= number_format((float) $product['minimum_stock'], 0, ',', '.') ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Harga Pokok Rata-rata</div>
                <div class="detail-value">
                    Rp<?= number_format((float) $product['average_cost'], 2, ',', '.') ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Harga Jual</div>
                <div class="detail-value">
                    Rp<?= number_format((float) $product['selling_price'], 0, ',', '.') ?>
                </div>
            </div>

            <div class="col-md-12">
                <div class="detail-label">Nilai Persediaan</div>

                <div class="stock-value">
                    Rp<?= number_format(
                        (float) $product['current_stock'] *
                        (float) $product['average_cost'],
                        2,
                        ',',
                        '.'
                    ) ?>
                </div>
            </div>

            <div class="col-md-12">
                <div class="detail-label">Deskripsi</div>
                <p class="mb-0">
                    <?= esc($product['description'] ?: '-') ?>
                </p>
            </div>

        </div>

        <hr class="my-4">

        <!-- RIWAYAT STOK -->
        <h5 class="fw-bold mb-3">
            <i class="bi bi-clock-history"></i>
            Riwayat Pergerakan Stok
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Jenis Transaksi</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Saldo Stok</th>
                        <th>Nilai Persediaan</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($movements)): ?>

                        <?php foreach ($movements as $i => $movement): ?>

                            <?php
                            $type = strtolower($movement['movement_type'] ?? '');

                            $label = $movementLabels[$type] ?? ucfirst($type ?: 'Lainnya');

                            $badge = $movementBadges[$type] ?? 'bg-secondary';

                            $date = !empty($movement['created_at'])
                                ? date('d-m-Y H:i', strtotime($movement['created_at']))
                                : '-';
                            ?>

                            <tr>

                                <td><?= $i + 1 ?></td>

                                <td>
                                    <?= esc($date) ?>
                                </td>

                                <td>
                                    <span class="badge <?= esc($badge) ?>">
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
                                        2,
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
                            <td colspan="8" class="text-center py-4 text-secondary">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada riwayat pergerakan stok.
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
