<?php
/**
 * @var string $title
 * @var array $products
 * @var int $totalProducts
 * @var float $totalStock
 * @var int $lowStock
 */

// Hilangkan desimal jika stok berupa bilangan bulat.
// Tetap tampilkan 3 desimal jika stok berupa pecahan.
$formatStock = static function ($value): string {
    $value = (float) $value;

    $decimals = abs($value - round($value)) < 0.000001
        ? 0
        : 3;

    return number_format($value, $decimals, ',', '.');
};
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title) ?> | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .main-content {
            padding: 35px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
        }

        .stat-number {
            font-size: 26px;
            font-weight: bold;
            color: #1e40af;
        }

        .table th {
            background: #f8fafc;
            color: #64748b;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="main-content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold">Inventory Management</h3>

            <p class="text-secondary">
                Kelola produk dan persediaan perusahaan.
            </p>
        </div>

        <a href="<?= site_url('dashboard') ?>"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
            Dashboard
        </a>

    </div>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary mb-2">Total Produk</p>

                <div class="stat-number">
                    <?= (int) ($totalProducts ?? 0) ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary mb-2">Total Stok</p>

                <div class="stat-number">
                    <?= $formatStock($totalStock ?? 0) ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary mb-2">Stok Menipis</p>

                <div class="stat-number text-danger">
                    <?= (int) ($lowStock ?? 0) ?>
                </div>
            </div>
        </div>

    </div>

    <!-- TABEL PRODUK -->
    <div class="table-card shadow-sm">

        <div class="d-flex gap-2 mb-3 flex-wrap">
            <a href="<?= site_url('inventory/stock-adjustments') ?>"
               class="btn btn-outline-info">
                <i class="bi bi-pencil-square"></i>
                Penyesuaian Stok
            </a>

            <a href="<?= site_url('inventory/categories') ?>"
               class="btn btn-outline-primary">
                <i class="bi bi-tags"></i>
                Kategori
            </a>

            <a href="<?= site_url('inventory/units') ?>"
               class="btn btn-outline-primary">
                <i class="bi bi-rulers"></i>
                Satuan
            </a>

            <a href="<?= site_url('inventory/reports/stock') ?>"
            class="btn btn-outline-success">
                <i class="bi bi-file-earmark-bar-graph"></i>
                Laporan Stok
            </a>
            
            <?php if (can('inventory', 'create')): ?>
<a href="<?= site_url('inventory/products/create') ?>"
               class="btn btn-primary">
                <i class="bi bi-plus-lg"></i>
                Tambah Produk
            </a>
<?php endif; ?>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Stok</th>
                        <th>Harga Jual</th>
                        <th>Status Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

               
                <tbody>

                    <?php if (!empty($products)): ?>

                        <?php foreach ($products as $i => $product): ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td>
                                    <strong>
                                        <?= esc($product['product_code']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= esc($product['product_name']) ?>
                                </td>

                                <td>
                                    <?= esc($product['category_name']) ?>
                                </td>

                                <td>
                                    <?= esc($product['unit_symbol']) ?>
                                </td>

                                <td>
                                    <?= number_format(
                                        (float) $product['current_stock'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    Rp<?= number_format(
                                        (float) $product['selling_price'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    <?php if (
                                        (float) $product['current_stock'] <=
                                        (float) $product['minimum_stock']
                                    ): ?>

                                        <span class="badge bg-danger">
                                            Stok Menipis
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-success">
                                            Tersedia
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="<?= site_url('inventory/products/detail/'.$product['id']) ?>"
                                        class="btn btn-sm btn-info text-white"
                                        title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <?php if (can('inventory', 'edit')): ?>
<a href="<?= site_url('inventory/products/edit/'.$product['id']) ?>"
                                        class="btn btn-sm btn-warning"
                                        title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
<?php endif; ?>

                                        <?php if ($product['status'] === 'active'): ?>

                                            <?php if (can('inventory', 'delete')): ?>
<form action="<?= site_url('inventory/products/delete/'.$product['id']) ?>"
                                                method="POST"
                                                onsubmit="return confirm('Nonaktifkan produk ini?')">

                                                <?= csrf_field() ?>

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Nonaktifkan">
                                                    <i class="bi bi-power"></i>
                                                </button>

                                            </form>
<?php endif; ?>

                                        <?php endif; ?>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-box-seam fs-1 text-secondary"></i>

                                <p class="text-secondary mt-2 mb-0">
                                    Belum ada produk.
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
