<?php
/**
 * @var array $orders
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Purchasing Management | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body style="background:#f4f6fa">

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold">Purchasing Management</h3>
            <p class="text-secondary mb-0">
                Kelola pesanan pembelian barang perusahaan.
            </p>
        </div>

        <?php if (can('purchasing', 'create')): ?>
<a href="<?= site_url('purchasing/create') ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Buat Purchase Order
        </a>
<?php endif; ?>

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

    <div class="card border-0 shadow-sm p-3">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nomor PO</th>
                        <th>Supplier</th>
                        <th>Tanggal Pesanan</th>
                        <th>Total Pembelian</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    
                <?php foreach ($orders as $i => $order): ?>

                    <tr>
                        <td><?= $i + 1 ?></td>

                        <td>
                            <strong><?= esc($order['po_number']) ?></strong>
                        </td>

                        <td><?= esc($order['supplier_name']) ?></td>

                        <td><?= esc($order['order_date']) ?></td>

                        <td>
                            Rp<?= number_format(
                                (float)$order['total_amount'],
                                2,
                                ',',
                                '.'
                            ) ?>
                        </td>

                        <td>
                            <?php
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

                            $status = $order['status'];
                            ?>

                            <span class="badge bg-<?= esc($statusColors[$status] ?? 'secondary') ?>">
                                <?= esc($statusLabels[$status] ?? $status) ?>
                            </span>
                        </td>

                        <!-- KOLOM AKSI -->
                        <td>
                            <?php if (in_array($status, ['ordered', 'partially_received'], true)): ?>

                                <?php if (can('purchasing', 'edit')): ?>
<a href="<?= site_url('purchasing/receive/'.$order['id']) ?>"
                                class="btn btn-sm btn-success">

                                    <i class="bi bi-box-arrow-in-down"></i>
                                    Terima Barang

                                </a>
<?php endif; ?>

                            <?php elseif ($status === 'received'): ?>

                                <span class="badge bg-success">Selesai</span>

                            <?php else: ?>

                                <span class="text-secondary">-</span>

                            <?php endif; ?>
                        </td>

                    </tr>

                <?php endforeach; ?>


                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                Belum ada Purchase Order.
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <a href="<?= site_url('dashboard') ?>"
       class="btn btn-outline-secondary mt-3">
        <i class="bi bi-arrow-left"></i>
        Dashboard
    </a>

</div>

</body>
</html>
